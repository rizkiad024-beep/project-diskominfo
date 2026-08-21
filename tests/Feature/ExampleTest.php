<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        Category::query()->create([
            'name' => 'Bantuan Umum',
            'description' => 'Pertanyaan umum',
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Buka tiket baru');
    }

    public function test_visitors_are_redirected_to_login_before_opening_a_ticket(): void
    {
        $response = $this->get(route('tickets.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_registered_customers_can_submit_a_ticket(): void
    {
        $category = Category::query()->create([
            'name' => 'Masalah Teknis',
            'is_active' => true,
        ]);

        $customer = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($customer)->post(route('tickets.store'), [
            'category_id' => $category->id,
            'subject' => 'Tidak dapat masuk',
            'description' => 'Saya tidak dapat masuk ke akun saya.',
            'priority' => 'medium',
        ]);

        $response->assertRedirect(route('tickets.create'));
        $this->assertDatabaseHas('tickets', [
            'user_id' => $customer->id,
            'subject' => 'Tidak dapat masuk',
            'status' => 'open',
        ]);
    }

    public function test_duplicate_email_cannot_be_registered_again(): void
    {
        User::factory()->create(['email' => 'budi@example.com']);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors('email');
    }
}
