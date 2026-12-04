@extends('layouts.app')

@section('title', 'Foglalásaim')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold">Foglalásaim</h1>
        <a href="{{ route('appointments.create') }}" class="rounded bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Új időpont</a>
    </div>

    <div class="space-y-3">
        @forelse ($appointments as $appointment)
            <div class="rounded border border-slate-200 bg-white p-4 flex flex-wrap items-center gap-4">
                <div class="flex-1 min-w-48">
                    <p class="font-semibold">{{ $appointment->service->name }}</p>
                    <p class="text-sm text-slate-600">
                        {{ $appointment->starts_at->translatedFormat('Y. F j., l H:i') }} · {{ $appointment->doctor->name }}
                    </p>
                </div>
                <span class="text-sm rounded bg-slate-100 px-2 py-1">{{ $appointment->statusLabel() }}</span>

                @if ($appointment->status === 'booked')
                    <a href="{{ route('appointments.edit', $appointment) }}" class="text-sm text-sky-700 underline">Módosítás</a>
                    <form method="POST" action="{{ route('appointments.destroy', $appointment) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 underline">Lemondás</button>
                    </form>
                @endif
            </div>
        @empty
            <p>Még nincs foglalásod.</p>
        @endforelse
    </div>
@endsection
