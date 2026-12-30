<?php

namespace Tests\Feature;

use App\Mail\AdminMessageReplied;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\SiteImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        $user = User::factory()->create([
            'email' => 'admin@hulumart.example',
            'password' => 'secret-pass-123',
        ]);
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.categories.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.messages.index'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'secret-pass-123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_can_create_edit_toggle_and_delete_product_with_image(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $admin = $this->createAdmin();
        $category = Category::factory()->create(['name' => 'Beverages', 'slug' => 'beverages']);

        $image = UploadedFile::fake()->image('water.jpg', 800, 600);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $category->id,
                'name' => 'Ambo Sparkling Water (6 Pack)',
                'description' => 'Naturally carbonated mineral water.',
                'price' => 270.00,
                'stock' => 40,
                'is_active' => 1,
                'image' => $image,
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->firstOrFail();
        $this->assertSame('ETB', config('hulumart.currency'));
        $this->assertSame('270.00', $product->price);
        $this->assertSame(40, $product->stock);
        $this->assertTrue($product->is_active);
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);

        // Product shows on storefront when filtering by its category
        $this->get(route('categories.index', ['category' => $category->slug]))
            ->assertStatus(200)
            ->assertSee('Ambo Sparkling Water (6 Pack)')
            ->assertSee('ETB 270.00');

        // Edit price and stock
        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'category_id' => $category->id,
                'name' => 'Ambo Sparkling Water (6 Pack)',
                'description' => 'Updated price.',
                'price' => 310.50,
                'stock' => 18,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('310.50', $product->price);
        $this->assertSame(18, $product->stock);

        // Toggle visibility off
        $this->actingAs($admin)
            ->patch(route('admin.products.toggle', $product))
            ->assertRedirect();

        $this->assertFalse($product->fresh()->is_active);

        // Delete product and remove stored image
        $storedPath = $product->image_path;
        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_admin_can_manage_categories_and_cannot_delete_non_empty_category(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Snacks',
                'description' => 'Biscuits and chips.',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Snacks')->firstOrFail();

        Product::factory()->for($category)->create();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $category->products()->delete();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_view_and_manage_contact_messages(): void
    {
        $admin = $this->createAdmin();
        $message = ContactMessage::factory()->create([
            'subject' => 'Delivery question',
            'read_at' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.messages.show', $message))
            ->assertStatus(200)
            ->assertSee('Delivery question');

        $this->assertNotNull($message->fresh()->read_at);

        $this->actingAs($admin)
            ->patch(route('admin.messages.toggle-read', $message))
            ->assertRedirect();

        $this->assertNull($message->fresh()->read_at);

        $this->actingAs($admin)
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'));

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_admin_can_update_and_reset_site_images_and_category_image(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $admin = $this->createAdmin();

        // Site Images page initializes default slots
        $this->actingAs($admin)
            ->get(route('admin.images.index'))
            ->assertStatus(200)
            ->assertSee('Homepage Hero Image');

        $hero = SiteImage::query()->where('key', 'hero_storefront')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.images.update', $hero), [
                'image' => UploadedFile::fake()->image('new-hero.jpg', 1200, 900),
                'alt_text' => 'Updated Hulu Mart Hero',
            ])
            ->assertRedirect();

        $hero->refresh();
        $this->assertNotNull($hero->image_path);
        Storage::disk('public')->assertExists($hero->image_path);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Updated Hulu Mart Hero');

        $oldPath = $hero->image_path;

        $this->actingAs($admin)
            ->put(route('admin.images.update', $hero), [
                'reset_to_default' => 1,
                'alt_text' => 'Default Hero',
            ])
            ->assertRedirect();

        $this->assertNull($hero->fresh()->image_path);
        Storage::disk('public')->assertMissing($oldPath);

        // Category background image upload
        $category = Category::factory()->create(['name' => 'Dairy', 'slug' => 'dairy']);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'Dairy',
                'description' => 'Fresh milk and eggs.',
                'is_active' => 1,
                'image' => UploadedFile::fake()->image('dairy-bg.jpg', 800, 600),
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertNotNull($category->image);
        Storage::disk('public')->assertExists($category->image);
    }

    public function test_customer_and_admin_can_exchange_replies_in_private_thread(): void
    {
        Mail::fake();

        $admin = $this->createAdmin();

        // Customer submits contact form and receives a private thread link
        $submit = $this->post(route('contact.submit'), [
            'name' => 'Abebe Kebede',
            'email' => 'abebe@example.com',
            'subject' => 'Pasta price question',
            'message' => 'Do you have Barilla pasta in stock?',
            'website' => '',
        ]);

        $submit->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success')
            ->assertSessionHas('contact_thread_url');

        $message = ContactMessage::query()->where('email', 'abebe@example.com')->firstOrFail();
        $this->assertNotNull($message->access_token);

        // Invalid token returns 404
        $this->get('/contact/thread/invalid-token-123')->assertNotFound();

        // Admin replies to the message
        $this->actingAs($admin)
            ->post(route('admin.messages.reply', $message), [
                'body' => 'Yes! It is in stock for ETB 350.',
            ])
            ->assertRedirect(route('admin.messages.show', $message));

        Mail::assertSent(AdminMessageReplied::class, function (AdminMessageReplied $mail) use ($message): bool {
            return $mail->hasTo($message->email) && str_contains($mail->reply->body, 'ETB 350');
        });

        // Customer live polling endpoint returns the reply
        $this->getJson(route('contact.thread.messages', $message->access_token))
            ->assertOk()
            ->assertJsonFragment(['body' => 'Yes! It is in stock for ETB 350.']);

        // Customer views admin reply on their private thread link
        $this->get(route('contact.thread', $message->access_token))
            ->assertStatus(200)
            ->assertSee('Do you have Barilla pasta in stock?')
            ->assertSee('Yes! It is in stock for ETB 350.');

        // Customer sends a follow-up reply, marking thread unread for admin
        $this->post(route('contact.thread.reply', $message->access_token), [
            'body' => 'Great, I will stop by today!',
        ])->assertRedirect(route('contact.thread', $message->access_token));

        $this->assertNull($message->fresh()->read_at);

        // Admin live polling endpoint returns the follow-up reply
        $this->actingAs($admin)
            ->getJson(route('admin.messages.replies', $message))
            ->assertOk()
            ->assertJsonFragment(['body' => 'Great, I will stop by today!']);

        // Admin sees the follow-up in the thread
        $this->actingAs($admin)
            ->get(route('admin.messages.show', $message))
            ->assertStatus(200)
            ->assertSee('Great, I will stop by today!');
    }

    public function test_brevo_https_api_sends_contact_and_admin_reply_emails(): void
    {
        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<abc@brevo>'], 201),
        ]);

        config([
            'hulumart.brevo_api_key' => 'xkeysib-test-key',
            'hulumart.contact.email' => 'hulumartdb@gmail.com',
            'mail.from.address' => 'hulumartdb@gmail.com',
            'mail.from.name' => 'Hulu Mart',
        ]);

        $admin = $this->createAdmin();

        $this->post(route('contact.submit'), [
            'name' => 'Sara Tesfaye',
            'email' => 'sara@example.com',
            'subject' => 'Store hours question',
            'message' => 'What time do you open on Sunday?',
            'website' => '',
        ])->assertRedirect(route('contact'));

        $message = ContactMessage::query()->where('email', 'sara@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.messages.reply', $message), [
                'body' => 'We open at 8:00 AM every day!',
            ])
            ->assertRedirect(route('admin.messages.show', $message))
            ->assertSessionHas('status', 'Reply sent to customer and emailed successfully.')
            ->assertSessionMissing('error');

        Http::assertSentCount(2);
    }
}
