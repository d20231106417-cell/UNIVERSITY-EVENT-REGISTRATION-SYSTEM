@extends('layouts.app')

@section('title', 'Review registration')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.registrations.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← Registration reviews</a>
    <p class="mt-5 text-sm font-semibold text-blue-700">EVENT REGISTRATION</p>
    <div class="mt-2 flex flex-wrap items-center gap-4">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $registration->event_name }}</h1>
        <span @class(['status-pill', 'status-pending' => $registration->status === 'Pending', 'status-approved' => $registration->status === 'Approved', 'status-rejected' => $registration->status === 'Rejected'])>{{ $registration->status }}</span>
    </div>
    <p class="mt-2 text-sm text-slate-500">Registered on {{ $registration->registration_date->format('d M Y') }} by {{ $registration->student->name }}</p>
</div>

@if ($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
        <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(260px,1fr)]">
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="text-lg font-bold text-slate-900">Event details</h2>
        <p class="mt-4 whitespace-pre-line break-words text-sm leading-7 text-slate-600">{{ $registration->event_details ?: 'No event details provided.' }}</p>
        <h2 class="mt-8 text-lg font-bold text-slate-900">Participant information</h2>
        <dl class="mt-5 space-y-4 text-sm">
            <div><dt class="font-medium text-slate-500">Name</dt><dd class="mt-1 font-semibold text-slate-800">{{ $registration->participant_name }}</dd></div>
            @if ($registration->participant_student_id)<div><dt class="font-medium text-slate-500">Student ID</dt><dd class="mt-1 text-slate-800">{{ $registration->participant_student_id }}</dd></div>@endif
            @if ($registration->participant_email)<div><dt class="font-medium text-slate-500">Email</dt><dd class="mt-1 break-all text-slate-800">{{ $registration->participant_email }}</dd></div>@endif
            @if ($registration->participant_phone)<div><dt class="font-medium text-slate-500">Phone</dt><dd class="mt-1 text-slate-800">{{ $registration->participant_phone }}</dd></div>@endif
        </dl>
    </section>
    <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">Review decision</h2>
        @if ($registration->status === 'Pending')
            <p class="mt-2 text-sm text-slate-500">Choose a decision after reviewing the details. Processed registrations are locked.</p>
            <form method="POST" action="{{ route('admin.registrations.update', $registration) }}" class="mt-5">
                @csrf
                @method('PUT')
                <label for="decision_note" class="block text-sm font-semibold text-slate-700">Decision note (optional)</label>
                <textarea id="decision_note" name="decision_note" rows="4" maxlength="2000" class="mt-2 w-full rounded-xl border border-slate-300 p-3 text-sm">{{ old('decision_note') }}</textarea>
                <div class="mt-4 flex flex-wrap gap-3">
                    <button type="submit" name="status" value="Approved" class="rounded-xl bg-emerald-700 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-800">Approve</button>
                    <button type="submit" name="status" value="Rejected" class="rounded-xl bg-rose-700 px-4 py-3 text-sm font-semibold text-white hover:bg-rose-800">Reject</button>
                </div>
            </form>
        @else
            <p class="mt-3 text-sm text-slate-600">This registration has been reviewed and is locked.</p>
            @if ($registration->reviewed_at)
                <p class="mt-3 text-sm text-slate-500">Reviewed {{ $registration->reviewed_at->format('d M Y H:i') }}@if ($registration->reviewer) by {{ $registration->reviewer->name }}@endif</p>
            @endif
            @if ($registration->decision_note)
                <p class="mt-3 whitespace-pre-line break-words text-sm text-slate-600">{{ $registration->decision_note }}</p>
            @endif
        @endif
    </section>
</div>
@endsection
