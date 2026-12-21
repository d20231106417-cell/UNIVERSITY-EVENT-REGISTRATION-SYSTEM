@extends('layouts.app')

@section('title', 'Edit registration')

@section('content')
<div class="mb-8"><a href="{{ route('student.registrations.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">← My registrations</a><h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Edit registration</h1><p class="mt-2 text-sm text-slate-500">Only Pending registrations can be edited.</p></div>
@include('student.registrations.form')
@endsection
