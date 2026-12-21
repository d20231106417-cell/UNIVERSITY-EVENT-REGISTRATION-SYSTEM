@extends('layouts.app')

@section('title', 'Registration reviews')

@section('content')
<div class="mb-8">
    <p class="text-sm font-semibold text-blue-700">ORGANISER WORKSPACE</p>
    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Registration reviews</h1>
    <p class="mt-2 text-sm text-slate-500">Review pending requests and view previous decisions.</p>
</div>

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    @if ($registrations->isEmpty())
        <div class="px-6 py-14 text-center">
            <h2 class="font-semibold text-slate-800">No registrations yet</h2>
            <p class="mt-2 text-sm text-slate-500">Student requests will appear here.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-6 py-3">Student</th><th class="px-6 py-3">Event</th><th class="px-6 py-3">Registration date</th><th class="px-6 py-3">Status</th><th class="px-6 py-3">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($registrations as $registration)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $registration->student->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $registration->event_name }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $registration->registration_date->format('d M Y') }}</td>
                            <td class="px-6 py-4"><span @class(['status-pill', 'status-pending' => $registration->status === 'Pending', 'status-approved' => $registration->status === 'Approved', 'status-rejected' => $registration->status === 'Rejected'])>{{ $registration->status }}</span></td>
                            <td class="px-6 py-4"><a href="{{ route('admin.registrations.show', $registration) }}" class="font-semibold text-blue-700 hover:underline">{{ $registration->status === 'Pending' ? 'Review' : 'View decision' }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $registrations->links() }}</div>
    @endif
</section>
@endsection
