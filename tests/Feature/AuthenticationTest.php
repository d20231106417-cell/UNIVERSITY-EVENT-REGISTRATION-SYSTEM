<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_log_in_and_open_the_student_dashboard(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->post(route('login.store'), [
            'email' => $student->email,
            'password' => 'password',
        ])->assertRedirect(route('student.home'));

        $this->assertAuthenticatedAs($student);
        $this->get(route('student.home'))->assertOk();
    }

    public function test_admin_can_log_in_and_open_the_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.home'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.home'))->assertOk();
    }

    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $student->email,
            'password' => 'incorrect',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'These credentials do not match our records.']);

        $this->assertGuest();
    }

    public function test_unauthorised_role_cannot_log_in(): void
    {
        $user = User::factory()->create(['role' => 'other']);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'This account is not authorised to access UniVents.']);

        $this->assertGuest();
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->from(route('login'))->post(route('login.store'), [])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('student.home'))->assertRedirect(route('login'));
    }

    public function test_registration_creates_a_student_even_if_admin_role_is_submitted(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Aina Rahman',
            'email' => 'aina@example.edu',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'role' => 'admin',
        ])->assertRedirect(route('student.home'));

        $this->assertDatabaseHas('users', ['email' => 'aina@example.edu', 'role' => 'student']);
        $this->assertAuthenticated();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Another Student',
            'email' => $user->email,
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_unconfirmed_password(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Aina Rahman',
            'email' => 'aina@example.edu',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'DifferentPass123!',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_student_and_admin_are_redirected_to_their_dashboards(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($student)->get(route('dashboard'))->assertRedirect(route('student.home'));
        $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('admin.home'));
    }

    public function test_student_and_admin_cannot_open_each_others_dashboards(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($student)->get(route('admin.home'))->assertForbidden();
        $this->actingAs($admin)->get(route('student.home'))->assertForbidden();
    }

    public function test_guest_is_redirected_from_the_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_repeated_failed_logins_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), ['email' => 'missing@example.edu', 'password' => 'incorrect'])
                ->assertSessionHasErrors('email');
        }

        $this->post(route('login.store'), ['email' => 'missing@example.edu', 'password' => 'incorrect'])
            ->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_repeated_signups_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('register.store'), ['email' => 'missing@example.edu'])
                ->assertSessionHasErrors(['name', 'password']);
        }

        $this->post(route('register.store'), ['email' => 'missing@example.edu'])
            ->assertTooManyRequests();
        $this->assertDatabaseCount('users', 0);
    }
}
