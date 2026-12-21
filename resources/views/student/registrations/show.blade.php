<div>
    <!-- Very little is needed to make a happy life. - Marcus Aurelius -->
</div>
@extends('layouts.app')

@section('title', $registration->event_name)

@section('content')
<div class="mb-8"><a href="{{ route('student.registrations.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← My registrations</a><p class="mt-5 text-sm font-semibold text-blue-700">EVENT REGISTRATION</p><div class="mt-2 flex flex-col justify-between gap-4 sm:flex-row sm:items-start"><div><h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $registration->event_name }}</h1><p class="mt-2 text-sm text-slate-500">Registered on {{ $registration->registration_date->format('d M Y') }}</p></div><span @class(['status-pill w-fit', 'status-pending' => $registration->status === 'Pending', 'status-approved' => $registration->status === 'Approved', 'status-rejected' => $registration->status === 'Rejected'])>{{ $registration->status }}</span></div></div>

<div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(260px,1fr)]">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-900/[.02] sm:p-8" aria-labelledby="event-details-title">
        <h2 id="event-details-title" class="text-lg font-bold text-slate-900">Event details</h2>
        <p class="mt-4 whitespace-pre-line break-words text-sm leading-7 text-slate-600">{{ $registration->event_details ?: 'No event details provided.' }}</p>
    </section>

    <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-900/[.02]" aria-labelledby="participant-title">
        <h2 id="participant-title" class="text-lg font-bold text-slate-900">Participant information</h2>
        <dl class="mt-5 space-y-4 text-sm">
            <div><dt class="font-medium text-slate-500">Name</dt><dd class="mt-1 font-semibold text-slate-800">{{ $registration->participant_name }}</dd></div>
            @if ($registration->participant_student_id)<div><dt class="font-medium text-slate-500">Student ID</dt><dd class="mt-1 text-slate-800">{{ $registration->participant_student_id }}</dd></div>@endif
            @if ($registration->participant_email)<div><dt class="font-medium text-slate-500">Email</dt><dd class="mt-1 break-all text-slate-800">{{ $registration->participant_email }}</dd></div>@endif
            @if ($registration->participant_phone)<div><dt class="font-medium text-slate-500">Phone</dt><dd class="mt-1 text-slate-800">{{ $registration->participant_phone }}</dd></div>@endif
        </dl>
    </section>
</div>

@if ($registration->status !== 'Pending' && $registration->decision_note)
    <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">Administrator note</h2>
        <p class="mt-3 whitespace-pre-line break-words text-sm text-slate-600">{{ $registration->decision_note }}</p>
    </section>
@endif

<div class="mt-6 flex flex-wrap gap-3">
    @if ($registration->status === 'Pending')
        <a href="{{ route('student.registrations.edit', $registration) }}" class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">Edit registration</a>
    @endif
    <a href="{{ route('student.registrations.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Back to registrations</a>
</div>
@endsection
