<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class PagesAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_loads_with_mission_vision_and_values(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200);
        $response->assertSee('About HULU MART');
        $response->assertSee('Mission');
        $response->assertSee('Vision');
        $response->assertSee('Core Values');
        $response->assertSee('Browse Products');
        $response->assertSee('Debre Birhan Branch');
        $response->assertSee('Haile Hotels and Resorts');
        $response->assertSee('Haile Hotel, Debre Birhan, ground floor');
        $response->assertSee('ሀይሌ ሆቴል ደብረ ብርሃን ምድር ቤት');
        $response->assertSee('+251 951 379815');
        $response->assertSee('+251 911 777499');
        $response->assertSee('View on Google Maps');
        $response->assertSee('https://maps.app.goo.gl/ECSvSoxfKzJ21vG6A?g_st=atm');
        $response->assertSee('maps.google.com/maps?q=');
    }

    public function test_contact_page_loads_with_verified_store_details(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('Contact Us');
        $response->assertSee('Send Us a Message');
        $response->assertSee('+251 951 379815');
        $response->assertSee('+251 911 777499');
        $response->assertSee('Haile Hotel, Debre Birhan, ground floor');
    }

    public function test_opening_hours_and_email_display_when_configured_and_hide_when_empty(): void
    {
        config([
            'hulumart.contact.hours' => null,
            'hulumart.contact.email' => null,
        ]);

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertDontSee('Opening Hours');

        config([
            'hulumart.contact.hours' => 'Daily, 8:00 AM - 9:00 PM',
            'hulumart.contact.email' => 'hello@hulumart.et',
        ]);

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('Opening Hours')
            ->assertSee('Daily, 8:00 AM - 9:00 PM')
            ->assertSee('hello@hulumart.et');
    }

    public function test_storefront_includes_translated_open_graph_and_meta_tags(): void
    {
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('<meta name="description"', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<meta property="og:locale" content="en_US"', false);

        $this->get(route('locale.switch', 'am'));

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('<meta property="og:locale" content="am_ET"', false)
            ->assertSee('<meta property="og:site_name" content="ሁሉ ማርት"', false);
    }

    public function test_contact_form_validates_inputs(): void
    {
        $this->post(route('contact.submit'), [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => 'Hi',
            'message' => 'Short',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_contact_form_saves_message_and_queues_email_when_configured(): void
    {
        Mail::fake();
        config(['hulumart.contact.email' => 'store@hulumart.et']);

        $this->post(route('contact.submit'), [
            'name' => 'Hanna Mekonnen',
            'email' => 'hanna@example.com',
            'subject' => 'Delivery Inquiry',
            'message' => 'Hello Hulu Mart, I would like to ask about product availability.',
            'website' => '',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Hanna Mekonnen',
            'email' => 'hanna@example.com',
            'subject' => 'Delivery Inquiry',
        ]);

        Mail::assertQueued(ContactMessageReceived::class, function (ContactMessageReceived $mail): bool {
            return $mail->hasTo('store@hulumart.et')
                && $mail->contactMessage->email === 'hanna@example.com';
        });
    }

    public function test_contact_form_saves_message_without_sending_email_when_recipient_is_empty(): void
    {
        Mail::fake();
        config(['hulumart.contact.email' => null]);

        $this->post(route('contact.submit'), [
            'name' => 'Abebe Kebede',
            'email' => 'abebe@example.com',
            'subject' => 'Product Question',
            'message' => 'Do you have white teff flour in stock today?',
            'website' => '',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'abebe@example.com',
        ]);

        Mail::assertNothingQueued();
    }

    public function test_contact_form_still_succeeds_if_mail_sending_fails(): void
    {
        config(['hulumart.contact.email' => 'store@hulumart.et']);
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP connection failed'));

        $this->post(route('contact.submit'), [
            'name' => 'Tigist Hailu',
            'email' => 'tigist@example.com',
            'subject' => 'Store Hours',
            'message' => 'Are you open on Sunday mornings in Debre Birhan?',
            'website' => '',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'tigist@example.com',
        ]);
    }

    public function test_contact_form_rejects_honeypot_submissions(): void
    {
        Mail::fake();

        $this->post(route('contact.submit'), [
            'name' => 'Spam Bot',
            'email' => 'bot@example.com',
            'subject' => 'Buy Now',
            'message' => 'Automated spam message content here.',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, ContactMessage::query()->count());
        Mail::assertNothingQueued();
    }

    public function test_contact_form_is_rate_limited(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Hanna Mekonnen',
            'email' => 'hanna@example.com',
            'subject' => 'Inquiry',
            'message' => 'Testing rate limit behavior on contact form.',
            'website' => '',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.submit'), $payload)
                ->assertRedirect(route('contact'));
        }

        $this->post(route('contact.submit'), $payload)
            ->assertStatus(429);
    }

    public function test_homepage_includes_redesigned_about_why_choose_and_gallery_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('About HULU MART');
        $response->assertSee('Why Choose HULU MART?');
        $response->assertSee('Freshness Across Every Shelf');
        $response->assertSee('gallery-store-home.jpg');
    }

    public function test_no_customer_authentication_routes_exist_and_admin_requires_login(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }
}
