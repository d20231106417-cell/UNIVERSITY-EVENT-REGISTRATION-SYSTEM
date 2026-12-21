<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminEventRegistrationController extends Controller
{
    public function index(): View
    {
        return view('admin.registrations.index', [
            'registrations' => EventRegistration::query()
                ->with('student')
                ->orderByRaw("CASE WHEN status = 'Pending' THEN 0 ELSE 1 END")
                ->latest()
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    public function show(EventRegistration $registration): View
    {
        return view('admin.registrations.show', [
            'registration' => $registration->load(['student', 'reviewer']),
        ]);
    }

    public function update(Request $request, EventRegistration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Approved', 'Rejected'])],
            'decision_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $updated = EventRegistration::query()
            ->whereKey($registration->id)
            ->where('status', 'Pending')
            ->update([
                'status' => $validated['status'],
                'decision_note' => $validated['decision_note'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'This registration has already been reviewed.');

        return redirect()->route('admin.registrations.show', $registration)
            ->with('status', 'Registration reviewed successfully.');
    }
}
