<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_internal_pages_or_actions(): void
    {
        foreach (['dashboard', 'members', 'report', 'export'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }

        $this->get(route('members.edit', 1))->assertRedirect(route('login'));
        $this->post(route('members.store'))->assertRedirect(route('login'));
        $this->put(route('members.update', 1))->assertRedirect(route('login'));
        $this->delete(route('members.destroy', 1))->assertRedirect(route('login'));
        $this->post(route('checkin', 1))->assertRedirect(route('login'));
        $this->post(route('checkout', 1))->assertRedirect(route('login'));
    }

    public function test_admin_can_sign_in_to_the_requested_page_and_sign_out(): void
    {
        $admin = User::factory()->create();

        $this->get(route('report'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('report'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('login'))->assertRedirect(route('dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('report'))->assertRedirect(route('login'));
    }

    public function test_incorrect_credentials_trigger_a_login_limit(): void
    {
        $admin = User::factory()->create();
        $login = route('login');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from($login)->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'incorrect',
            ])->assertRedirect($login)->assertSessionHasErrors([
                'email' => 'Email atau kata sandi salah.',
            ]);
        }

        $this->from($login)->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_command_creates_a_user_with_a_hashed_password(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama admin', 'Admin Uji')
            ->expectsQuestion('Email admin', 'ADMIN-UJI@example.test')
            ->expectsQuestion('Kata sandi (minimal 12 karakter)', 'sandi-khusus-uji')
            ->expectsQuestion('Ulangi kata sandi', 'sandi-khusus-uji')
            ->assertSuccessful();

        $admin = User::where('email', 'admin-uji@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('sandi-khusus-uji', $admin->password));
    }
}
