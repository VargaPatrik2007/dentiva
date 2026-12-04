@extends('layouts.app')

@section('title', $patient->name)

@section('content')
    @include('admin.partials.nav')

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold">{{ $patient->name }}</h1>
        <a href="{{ route('admin.patients.edit', $patient) }}" class="text-sky-700 underline">Adatok módosítása</a>
    </div>

    <dl class="rounded border border-slate-200 bg-white p-6 grid gap-3 sm:grid-cols-[10rem_1fr] mb-8">
        <dt class="font-medium">Email</dt><dd>{{ $patient->email }}</dd>
        <dt class="font-medium">Telefon</dt><dd>{{ $patient->phone ?? '–' }}</dd>
        <dt class="font-medium">Regisztrált</dt><dd>{{ $patient->created_at->format('Y.m.d.') }}</dd>
    </dl>

    <h2 class="text-xl font-semibold mb-3">Foglalásai</h2>
    <ul class="space-y-2">
        @forelse ($patient->appointments as $appointment)
            <li class="rounded border border-slate-200 bg-white px-4 py-3">
                {{ $appointment->starts_at->format('Y.m.d. H:i') }} – {{ $appointment->service->name }}
                ({{ $appointment->doctor->name }}) · {{ $appointment->statusLabel() }}
            </li>
        @empty
            <li>Nincs foglalása.</li>
        @endforelse
    </ul>
@endsection
