@extends('layouts.app')

@section('title', 'Időbeosztásom')

@section('content')
    @include('doctor.partials.nav')

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold">Időbeosztásom</h1>
        <a href="{{ route('doctor.working-hours.create') }}" class="rounded bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Új rendelési nap</a>
    </div>

    <div class="space-y-2">
        @forelse ($workingHours as $workingHour)
            <div class="rounded border border-slate-200 bg-white px-4 py-3 flex flex-wrap gap-4">
                <span class="w-28 font-medium">{{ $workingHour->dayName() }}</span>
                <span>{{ substr($workingHour->start_time, 0, 5) }} – {{ substr($workingHour->end_time, 0, 5) }}</span>
                <a href="{{ route('doctor.working-hours.edit', $workingHour) }}" class="ml-auto text-sm text-sky-700 underline">Módosítás</a>
            </div>
        @empty
            <p>Még nincs rendelési időd megadva.</p>
        @endforelse
    </div>
@endsection
