<?php

namespace Tests\Feature;

use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentEventRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_an_event_registration(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)->post(route('student.registrations.store'), [
            'event_name' => 'Campus Innovation Day',
            'event_details' => 'A campus showcase for student prototypes and new ideas.',
            'registration_date' => '2026-12-20',
            'participant_name' => 'Aina Rahman',
            'participant_student_id' => 'S12345',
            'participant_email' => 'aina@example.edu',
            'participant_phone' => '0123456789',
        ]);

        $response->assertRedirect(route('student.registrations.index'));
        $this->assertDatabaseHas('event_registrations', [
            'user_id' => $student->id,
            'event_name' => 'Campus Innovation Day',
            'event_details' => 'A campus showcase for student prototypes and new ideas.',
            'participant_name' => 'Aina Rahman',
            'status' => 'Pending',
        ]);
        $this->assertSame('2026-12-20', EventRegistration::query()->firstOrFail()->registration_date->toDateString());
    }

    public function test_student_receives_required_field_errors_for_an_empty_registration(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)
            ->from(route('student.registrations.create'))
            ->post(route('student.registrations.store'), []);

        $response->assertRedirect(route('student.registrations.create'));
        $response->assertSessionHasErrors(['event_name', 'event_details', 'registration_date', 'participant_name']);
    }

    public function test_student_can_update_their_own_pending_registration(): void
    {
        $student = $this->createStudent();
        $registration = $this->createRegistration($student);

        $response = $this->actingAs($student)->put(route('student.registrations.update', $registration), [
            'event_name' => 'Updated event',
            'event_details' => 'Updated event information for participants.',
            'registration_date' => '2026-12-21',
            'participant_name' => 'Aina Rahman',
            'participant_student_id' => 'S12345',
            'participant_email' => 'aina@example.edu',
            'participant_phone' => '0123456789',
        ]);

        $response->assertRedirect(route('student.registrations.index'));
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'event_name' => 'Updated event',
            'event_details' => 'Updated event information for participants.',
            'status' => 'Pending',
        ]);
        $this->assertSame('2026-12-21', $registration->refresh()->registration_date->toDateString());
    }

    public function test_student_can_delete_their_own_pending_registration(): void
    {
        $student = $this->createStudent();
        $registration = $this->createRegistration($student);

        $response = $this->actingAs($student)->delete(route('student.registrations.destroy', $registration));

        $response->assertRedirect(route('student.registrations.index'));
        $this->assertDatabaseMissing('event_registrations', ['id' => $registration->id]);
    }

    public function test_student_can_see_event_details_only_on_the_registration_details_page(): void
    {
        $student = $this->createStudent();
        $registration = $this->createRegistration($student, [
            'event_details' => 'A workshop with talks and hands-on group activities.',
        ]);

        $response = $this->actingAs($student)->get(route('student.registrations.index'));

        $response->assertOk();
        $response->assertDontSee('A workshop with talks and hands-on group activities.');

        $this->get(route('student.registrations.show', $registration))
            ->assertOk()
            ->assertSee('A workshop with talks and hands-on group activities.');
    }

    public function test_student_cannot_edit_another_students_registration(): void
    {
        $student = $this->createStudent();
        $otherStudent = $this->createStudent();
        $registration = $this->createRegistration($otherStudent);

        $response = $this->actingAs($student)->get(route('student.registrations.edit', $registration));

        $response->assertNotFound();
    }

    public function test_student_cannot_delete_another_students_registration(): void
    {
        $student = $this->createStudent();
        $otherStudent = $this->createStudent();
        $registration = $this->createRegistration($otherStudent);

        $response = $this->actingAs($student)->delete(route('student.registrations.destroy', $registration));

        $response->assertNotFound();
        $this->assertDatabaseHas('event_registrations', ['id' => $registration->id]);
    }

    public function test_student_cannot_update_a_registration_after_it_has_been_reviewed(): void
    {
        $student = $this->createStudent();
        $registration = $this->createRegistration($student, ['status' => 'Approved']);

        $response = $this->actingAs($student)->put(route('student.registrations.update', $registration), [
            'event_name' => 'Changed event',
            'event_details' => 'Updated event information for participants.',
            'registration_date' => '2026-12-21',
            'participant_name' => 'Aina Rahman',
        ]);

        $response->assertNotFound();
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'event_name' => 'Campus Innovation Day',
            'status' => 'Approved',
        ]);
    }

    public function test_student_cannot_delete_a_registration_after_it_has_been_reviewed(): void
    {
        $student = $this->createStudent();
        $registration = $this->createRegistration($student, ['status' => 'Rejected']);

        $response = $this->actingAs($student)->delete(route('student.registrations.destroy', $registration));

        $response->assertNotFound();
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => 'Rejected',
        ]);
    }

    public function test_guest_is_redirected_to_login_from_registration_management(): void
    {
        $response = $this->get(route('student.registrations.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_student_registration_management(): void
    {
        $admin = $this->createStudent();
        $admin->forceFill(['role' => 'admin'])->save();

        $response = $this->actingAs($admin)->get(route('student.registrations.index'));

        $response->assertForbidden();
    }

    public function test_new_student_can_open_the_dashboard_after_registering(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Aina Rahman',
            'email' => 'aina@example.edu',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ]);

        $response->assertRedirect(route('student.home'));
        $this->get(route('student.home'))->assertOk();
    }

    public function test_student_cannot_view_or_update_another_students_registration(): void
    {
        $student = $this->createStudent();
        $registration = $this->createRegistration($this->createStudent());

        $this->actingAs($student)->get(route('student.registrations.show', $registration))->assertNotFound();
        $this->put(route('student.registrations.update', $registration), [
            'event_name' => 'Changed event',
            'event_details' => 'Changed details',
            'registration_date' => '2026-12-21',
            'participant_name' => 'Another participant',
        ])->assertNotFound();

        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'event_name' => 'Campus Innovation Day',
        ]);
    }

    public function test_student_cannot_set_a_registration_status_in_the_request(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student)->post(route('student.registrations.store'), [
            'event_name' => 'Campus Innovation Day',
            'event_details' => 'A campus showcase.',
            'registration_date' => '2026-12-20',
            'participant_name' => 'Aina Rahman',
            'status' => 'Approved',
            'reviewed_by' => 1,
        ])->assertRedirect(route('student.registrations.index'));

        $this->assertDatabaseHas('event_registrations', [
            'user_id' => $student->id,
            'status' => 'Pending',
            'reviewed_by' => null,
        ]);
    }

    public function test_student_cannot_submit_an_invalid_date_or_participant_email(): void
    {
        $student = $this->createStudent();

        $this->actingAs($student)->from(route('student.registrations.create'))
            ->post(route('student.registrations.store'), [
                'event_name' => 'Campus Innovation Day',
                'event_details' => 'A campus showcase.',
                'registration_date' => 'invalid date',
                'participant_name' => 'Aina Rahman',
                'participant_email' => 'invalid-email',
            ])->assertSessionHasErrors(['registration_date', 'participant_email']);

        $this->assertDatabaseCount('event_registrations', 0);
    }

    public function test_student_cannot_open_the_edit_form_after_review(): void
    {
        $student = $this->createStudent();
        $registration = $this->createRegistration($student, ['status' => 'Approved']);

        $this->actingAs($student)->get(route('student.registrations.edit', $registration))->assertNotFound();
    }

    public function test_student_dashboard_counts_only_their_own_registrations(): void
    {
        $student = $this->createStudent();
        $this->createRegistration($student);
        $this->createRegistration($this->createStudent());

        $this->actingAs($student)->get(route('student.home'))
            ->assertOk()
            ->assertViewHas('registrationCounts', fn ($counts): bool => $counts->get('Pending') === 1 && $counts->sum() === 1);
    }

    private function createStudent(): User
    {
        return User::factory()->create()->refresh();
    }

    private function createRegistration(User $student, array $attributes = []): EventRegistration
    {
        $registration = $student->eventRegistrations()->create(array_merge([
            'event_name' => 'Campus Innovation Day',
            'event_details' => 'A campus showcase for student prototypes and new ideas.',
            'registration_date' => '2026-12-20',
            'participant_name' => 'Aina Rahman',
            'participant_student_id' => 'S12345',
            'participant_email' => 'aina@example.edu',
            'participant_phone' => '0123456789',
        ], $attributes));

        if (isset($attributes['status'])) {
            $registration->forceFill(['status' => $attributes['status']])->save();
        }

        return $registration;
    }
}
