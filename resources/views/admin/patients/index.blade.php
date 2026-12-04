@extends('layouts.app')

@section('title', 'Páciensek')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Páciensek</h1>

    <div class="overflow-x-auto rounded border border-slate-200 bg-white">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr>
                    <th class="px-4 py-2">Név</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Telefon</th>
                    <th class="px-4 py-2">Foglalások</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($patients as $patient)
                    <tr class="border-t border-slate-200">
                        <td class="px-4 py-2">
                            <a href="{{ route('admin.patients.show', $patient) }}" class="text-sky-700 underline">{{ $patient->name }}</a>
                        </td>
                        <td class="px-4 py-2">{{ $patient->email }}</td>
                        <td class="px-4 py-2">{{ $patient->phone ?? '–' }}</td>
                        <td class="px-4 py-2">{{ $patient->appointments_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
