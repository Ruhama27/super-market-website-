<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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
    }

    public function test_contact_page_loads_without_invented_contact_details(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('Contact HULU MART');
        $response->assertSee('Send Us a Message');
        $response->assertSee('HULU_CONTACT_PHONE');
    }

    public function test_contact_form_validates_inputs_and_submits_successfully(): void
    {
        $this->post(route('contact.submit'), [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => 'Hi',
            'message' => 'Short',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->post(route('contact.submit'), [
            'name' => 'Hanna Mekonnen',
            'email' => 'hanna@example.com',
            'subject' => 'Delivery Inquiry',
            'message' => 'Hello Hulu Mart, I would like to ask about delivery availability.',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('contact_success');
    }

    public function test_homepage_includes_redesigned_about_why_choose_and_gallery_sections(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('About HULU MART');
        $response->assertSee('Why Choose HULU MART?');
        $response->assertSee('Freshness Across Every Shelf');
        $response->assertSee('gallery-produce.jpg');
    }

    public function test_no_authentication_or_admin_routes_exist(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->get('/admin')->assertNotFound();
    }
}
