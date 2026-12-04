@extends('layouts.app')

@section('title', 'Foglalások')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Foglalások</h1>

    <div class="overflow-x-auto rounded border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr>
                    <th class="px-4 py-2">Időpont</th>
                    <th class="px-4 py-2">Páciens</th>
                    <th class="px-4 py-2">Orvos</th>
                    <th class="px-4 py-2">Szolgáltatás</th>
                    <th class="px-4 py-2">Állapot</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($appointments as $appointment)
                    <tr class="border-t border-slate-200">
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.appointments.show', $appointment) }}" class="text-sky-700 underline">
                                {{ $appointment->starts_at->format('Y.m.d. H:i') }}
                            </a>
                        </td>
                        <td class="px-4 py-2">{{ $appointment->patient->name }}</td>
                        <td class="px-4 py-2">{{ $appointment->doctor->name }}</td>
                        <td class="px-4 py-2">{{ $appointment->service->name }}</td>
                        <td class="px-4 py-2">{{ $appointment->statusLabel() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-4">Nincs foglalás.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
