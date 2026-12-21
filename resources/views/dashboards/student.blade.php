@extends('layouts.app')

@section('title', 'Student dashboard')

@section('content')
<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="text-sm font-semibold text-blue-700">STUDENT PORTAL</p><h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Welcome, {{ auth()->user()->name }}</h1><p class="mt-2 text-sm text-slate-500">Your campus event activity at a glance.</p></div>
    <div class="flex flex-wrap items-center gap-3 sm:shrink-0 sm:justify-end"><a href="{{ route('student.registrations.create') }}" class="rounded-xl bg-blue-700 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">Add registration <span aria-hidden="true">＋</span></a><a href="{{ route('student.registrations.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Manage registrations</a></div>
</div>

<section class="student-banner relative overflow-hidden rounded-3xl p-6 text-white sm:p-8 lg:p-10"><div class="relative z-10 max-w-xl"><p class="text-xs font-bold tracking-[.16em] text-cyan-200">MAKE THE MOST OF CAMPUS</p><h2 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">There’s always something happening.</h2><p class="mt-3 max-w-lg text-sm leading-6 text-blue-100/80">Your registrations and their latest status will appear here.</p></div><div class="banner-orbit" aria-hidden="true"><span></span><i></i><b></b></div></section>

<section class="mt-8 grid gap-4 sm:grid-cols-3">
    @foreach ([['label' => 'Total registrations', 'value' => $registrationCounts->sum(), 'symbol' => '▤', 'tone' => 'blue'], ['label' => 'Pending', 'value' => $registrationCounts->get('Pending', 0), 'symbol' => '◷', 'tone' => 'amber'], ['label' => 'Approved', 'value' => $registrationCounts->get('Approved', 0), 'symbol' => '✓', 'tone' => 'emerald']] as $stat)
        <article class="stat-card"><div class="flex items-start justify-between"><p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p><span class="stat-icon stat-icon-{{ $stat['tone'] }}">{{ $stat['symbol'] }}</span></div><p class="mt-5 text-3xl font-bold tracking-tight text-slate-900">{{ $stat['value'] }}</p></article>
    @endforeach
</section>

<section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/[.02] sm:p-7">
    <div class="mb-5"><p class="text-xs font-bold tracking-[.14em] text-blue-700">QUICK REGISTRATION</p><h2 class="mt-2 text-xl font-bold text-slate-900">Register for an event</h2><p class="mt-1 text-sm text-slate-500">Fill in the event and participant details to submit a Pending registration.</p></div>
    @include('student.registrations.form')
</section>

@endsection
