@extends('layouts.app')

@section('title', 'Rendelési idők')

@section('content')
    @include('admin.partials.nav')

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold">Rendelési idők</h1>
        <a href="{{ route('admin.working-hours.create') }}" class="rounded bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Új rendelési idő</a>
    </div>

    <div class="overflow-x-auto rounded border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr>
                    <th class="px-4 py-2">Orvos</th>
                    <th class="px-4 py-2">Nap</th>
                    <th class="px-4 py-2">Idő</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($workingHours as $workingHour)
                    <tr class="border-t border-slate-200">
                        <td class="px-4 py-2">{{ $workingHour->doctor->name }}</td>
                        <td class="px-4 py-2">{{ $workingHour->dayName() }}</td>
                        <td class="px-4 py-2">{{ substr($workingHour->start_time, 0, 5) }} – {{ substr($workingHour->end_time, 0, 5) }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.working-hours.edit', $workingHour) }}" class="text-sky-700 underline">Módosítás</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-4">Nincs megadott rendelési idő.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
