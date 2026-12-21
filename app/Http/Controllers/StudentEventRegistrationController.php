<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentEventRegistrationController extends Controller
{
    public function index(): View
    {
        /** @var User $student */
        $student = auth()->user();

        return view('student.registrations.index', [
            'registrations' => $student->eventRegistrations()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('student.registrations.create', [
            'registration' => new EventRegistration,
            'formAction' => route('student.registrations.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function show(int $registration): View
    {
        /** @var User $student */
        $student = auth()->user();

        return view('student.registrations.show', [
            'registration' => $student->eventRegistrations()->whereKey($registration)->firstOrFail(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedRegistration($request);

        /** @var User $student */
        $student = auth()->user();
        $student->eventRegistrations()->create($validated);

        return redirect()->route('student.registrations.index')
            ->with('status', 'Event registration added successfully.');
    }

    public function edit(int $registration): View
    {
        return view('student.registrations.edit', [
            'registration' => $this->pendingRegistration($registration),
            'formAction' => route('student.registrations.update', $registration),
            'formMethod' => 'PUT',
        ]);
    }

    public function update(Request $request, int $registration): RedirectResponse
    {
        $validated = $this->validatedRegistration($request);
        $updated = $this->pendingRegistrations()->whereKey($registration)->update($validated);
        abort_unless($updated === 1, 404);

        return redirect()->route('student.registrations.index')
            ->with('status', 'Pending event registration updated successfully.');
    }

    public function destroy(int $registration): RedirectResponse
    {
        $deleted = $this->pendingRegistrations()->whereKey($registration)->delete();
        abort_unless($deleted === 1, 404);

        return redirect()->route('student.registrations.index')
            ->with('status', 'Pending event registration deleted successfully.');
    }

    /**
     * @return array{event_name: string, event_details: string, registration_date: string, participant_name: string, participant_student_id: ?string, participant_email: ?string, participant_phone: ?string}
     */
    private function validatedRegistration(Request $request): array
    {
        return $request->validate([
            'event_name' => ['required', 'string', 'max:200'],
            'event_details' => ['required', 'string', 'max:3000'],
            'registration_date' => ['required', 'date'],
            'participant_name' => ['required', 'string', 'max:255'],
            'participant_student_id' => ['nullable', 'string', 'max:50'],
            'participant_email' => ['nullable', 'email', 'max:255'],
            'participant_phone' => ['nullable', 'string', 'max:30'],
        ]);
    }

    private function pendingRegistration(int $registration): EventRegistration
    {
        return $this->pendingRegistrations()->whereKey($registration)->firstOrFail();
    }

    private function pendingRegistrations(): HasMany
    {
        /** @var User $student */
        $student = auth()->user();

        return $student->eventRegistrations()->where('status', 'Pending');
    }
}
