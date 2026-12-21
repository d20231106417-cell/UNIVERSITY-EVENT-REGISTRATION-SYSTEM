<?php

namespace Tests\Feature;

use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_pending_registration_details(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->createRegistration();

        $this->actingAs($admin)->get(route('admin.registrations.index'))
            ->assertOk()
            ->assertSee('Campus Innovation Day');

        $this->get(route('admin.registrations.show', $registration))
            ->assertOk()
            ->assertSee('A campus showcase')
            ->assertSee('Aina Rahman')
            ->assertSee('Approve')
            ->assertSee('Reject');
    }

    public function test_admin_can_approve_a_pending_registration(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->createRegistration();

        $response = $this->actingAs($admin)->put(route('admin.registrations.update', $registration), [
            'status' => 'Approved',
            'decision_note' => 'Approved for participation.',
        ]);

        $response->assertRedirect(route('admin.registrations.show', $registration));
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => 'Approved',
            'reviewed_by' => $admin->id,
            'decision_note' => 'Approved for participation.',
        ]);
        $this->assertNotNull($registration->refresh()->reviewed_at);
    }

    public function test_admin_can_reject_a_pending_registration(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->createRegistration();

        $response = $this->actingAs($admin)->put(route('admin.registrations.update', $registration), [
            'status' => 'Rejected',
        ]);

        $response->assertRedirect(route('admin.registrations.show', $registration));
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => 'Rejected',
            'reviewed_by' => $admin->id,
            'decision_note' => null,
        ]);
        $this->assertNotNull($registration->refresh()->reviewed_at);
    }

    public function test_admin_cannot_change_a_processed_decision(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->createRegistration();
        $registration->forceFill([
            'status' => 'Approved',
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
            'decision_note' => 'Original decision.',
        ])->save();

        $response = $this->actingAs($admin)->put(route('admin.registrations.update', $registration), [
            'status' => 'Rejected',
            'decision_note' => 'Changed decision.',
        ]);

        $response->assertConflict();
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => 'Approved',
            'decision_note' => 'Original decision.',
        ]);
        $this->get(route('admin.registrations.show', $registration))
            ->assertOk()
            ->assertDontSee('value="Rejected"', false)
            ->assertDontSee('value="Approved"', false);
    }

    public function test_admin_cannot_set_a_registration_to_pending(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->createRegistration();

        $response = $this->actingAs($admin)->from(route('admin.registrations.show', $registration))
            ->put(route('admin.registrations.update', $registration), ['status' => 'Pending']);

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => 'Pending',
            'reviewed_by' => null,
        ]);
    }

    public function test_admin_cannot_save_an_oversized_decision_note(): void
    {
        $admin = $this->createAdmin();
        $registration = $this->createRegistration();

        $response = $this->actingAs($admin)->from(route('admin.registrations.show', $registration))
            ->put(route('admin.registrations.update', $registration), [
                'status' => 'Approved',
                'decision_note' => str_repeat('a', 2001),
            ]);

        $response->assertSessionHasErrors('decision_note');
        $this->assertDatabaseHas('event_registrations', ['id' => $registration->id, 'status' => 'Pending']);
    }

    public function test_student_cannot_review_a_registration(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $registration = $this->createRegistration($student);

        $this->actingAs($student)->get(route('admin.registrations.index'))->assertForbidden();
        $this->get(route('admin.registrations.show', $registration))->assertForbidden();
        $this->put(route('admin.registrations.update', $registration), ['status' => 'Approved'])->assertForbidden();
        $this->assertDatabaseHas('event_registrations', ['id' => $registration->id, 'status' => 'Pending']);
    }

    public function test_guest_is_redirected_to_login_from_registration_reviews(): void
    {
        $registration = $this->createRegistration();

        $this->get(route('admin.registrations.index'))->assertRedirect(route('login'));
        $this->get(route('admin.registrations.show', $registration))->assertRedirect(route('login'));
        $this->put(route('admin.registrations.update', $registration), ['status' => 'Approved'])
            ->assertRedirect(route('login'));
        $this->assertDatabaseHas('event_registrations', ['id' => $registration->id, 'status' => 'Pending']);
    }

    public function test_student_can_view_the_administrators_decision_note(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $admin = $this->createAdmin();
        $registration = $this->createRegistration($student);
        $this->actingAs($admin)->put(route('admin.registrations.update', $registration), [
            'status' => 'Rejected',
            'decision_note' => 'Please provide more event details.',
        ])->assertRedirect();

        $this->actingAs($student)->get(route('student.registrations.show', $registration))
            ->assertOk()
            ->assertSee('Rejected')
            ->assertSee('Please provide more event details.');
        $this->delete(route('student.registrations.destroy', $registration))->assertNotFound();
        $this->assertDatabaseHas('event_registrations', ['id' => $registration->id, 'status' => 'Rejected']);
    }

    public function test_admin_dashboard_counts_registrations_and_pending_reviews(): void
    {
        $admin = $this->createAdmin();
        $this->createRegistration();
        $reviewed = $this->createRegistration();
        $reviewed->forceFill(['status' => 'Approved'])->save();

        $this->actingAs($admin)->get(route('admin.home'))
            ->assertOk()
            ->assertViewHas('studentCount', 2)
            ->assertViewHas('registrationCount', 2)
            ->assertViewHas('pendingCount', 1);
    }

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function createRegistration(?User $student = null): EventRegistration
    {
        $student ??= User::factory()->create();

        return $student->eventRegistrations()->create([
            'event_name' => 'Campus Innovation Day',
            'event_details' => 'A campus showcase',
            'registration_date' => '2026-12-20',
            'participant_name' => 'Aina Rahman',
        ]);
    }
}
