@extends('layouts.app')

@section('title', 'My registrations')

@section('content')
<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="text-sm font-semibold text-blue-700">STUDENT PORTAL</p><h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">My registrations</h1><p class="mt-2 text-sm text-slate-500">View and manage your event registrations. Open an event to read its full details.</p></div>
    <a href="{{ route('student.registrations.create') }}" class="w-fit rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">Add registration <span aria-hidden="true">＋</span></a>
</div>

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm shadow-slate-900/[.02]">
    @if ($registrations->isEmpty())
        <div class="px-6 py-14 text-center"><span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-xl text-blue-700" aria-hidden="true">✦</span><h2 class="mt-4 font-semibold text-slate-800">No registrations yet</h2><p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500">Add an event registration to start tracking your requests.</p></div>
    @else
        <div class="overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-6 py-3 font-semibold">Event</th><th class="px-6 py-3 font-semibold">Registration date</th><th class="px-6 py-3 font-semibold">Participant</th><th class="px-6 py-3 font-semibold">Status</th><th class="px-6 py-3 font-semibold">Actions</th></tr></thead><tbody class="divide-y divide-slate-100">
            @foreach ($registrations as $registration)
                <tr><td class="max-w-sm px-6 py-4 font-semibold text-slate-800"><a href="{{ route('student.registrations.show', $registration) }}" class="text-blue-800 hover:underline focus-visible:rounded focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">{{ $registration->event_name }}</a></td><td class="px-6 py-4 text-slate-500">{{ $registration->registration_date->format('d M Y') }}</td><td class="px-6 py-4 text-slate-600">{{ $registration->participant_name }}@if ($registration->participant_student_id)<span class="mt-1 block text-xs text-slate-400">{{ $registration->participant_student_id }}</span>@endif</td><td class="px-6 py-4"><span @class(['status-pill', 'status-pending' => $registration->status === 'Pending', 'status-approved' => $registration->status === 'Approved', 'status-rejected' => $registration->status === 'Rejected'])>{{ $registration->status }}</span></td><td class="px-6 py-4">
                    @if ($registration->status === 'Pending')
                        <div class="flex items-center gap-3"><a href="{{ route('student.registrations.edit', $registration) }}" class="font-semibold text-blue-700 hover:text-blue-900">Edit</a><form method="POST" action="{{ route('student.registrations.destroy', $registration) }}" onsubmit="return confirm('Delete this pending registration?')">@csrf @method('DELETE')<button type="submit" class="font-semibold text-rose-700 hover:text-rose-900">Delete</button></form></div>
                    @else
                        <span class="text-xs text-slate-400">Locked after review</span>
                    @endif
                </td></tr>
            @endforeach
        </tbody></table></div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $registrations->links() }}</div>
    @endif
</section>
@endsection
