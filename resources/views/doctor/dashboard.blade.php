@extends('layouts.app')

@section('title', 'Orvosi felület')

@section('content')
    @include('doctor.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Mai foglalások</h1>

    <div class="space-y-3">
        @forelse ($todaysAppointments as $appointment)
            <a href="{{ route('doctor.appointments.show', $appointment) }}" class="block rounded border border-slate-200 bg-white p-4 hover:bg-slate-50">
                <span class="font-semibold">{{ $appointment->starts_at->format('H:i') }}</span>
                – {{ $appointment->patient->name }} ({{ $appointment->service->name }})
            </a>
        @empty
            <p>Mára nincs foglalásod.</p>
        @endforelse
    </div>
@endsection
