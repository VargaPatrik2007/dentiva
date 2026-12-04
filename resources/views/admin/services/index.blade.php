@extends('layouts.app')

@section('title', 'Szolgáltatások kezelése')

@section('content')
    @include('admin.partials.nav')

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold">Szolgáltatások</h1>
        <a href="{{ route('admin.services.create') }}" class="rounded bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Új szolgáltatás</a>
    </div>

    <div class="overflow-x-auto rounded border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr>
                    <th class="px-4 py-2">Név</th>
                    <th class="px-4 py-2">Időtartam</th>
                    <th class="px-4 py-2">Ár</th>
                    <th class="px-4 py-2">Aktív</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr class="border-t border-slate-200">
                        <td class="px-4 py-2">{{ $service->name }}</td>
                        <td class="px-4 py-2">{{ $service->duration_minutes }} perc</td>
                        <td class="px-4 py-2">{{ $service->formattedPrice() }}</td>
                        <td class="px-4 py-2">{{ $service->is_active ? 'Igen' : 'Nem' }}</td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-sky-700 underline">Módosítás</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
