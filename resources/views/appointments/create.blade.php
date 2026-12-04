@extends('layouts.app')

@section('title', 'Időpontfoglalás')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Időpontfoglalás</h1>

    <form method="POST" action="{{ route('appointments.store') }}" class="max-w-xl space-y-4 rounded border border-slate-200 bg-white p-6">
        @csrf

        <div>
            <label for="service_id" class="block text-sm font-medium">1. Válassz szolgáltatást</label>
            <select id="service_id" name="service_id" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                @foreach ($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }} ({{ $service->duration_minutes }} perc, {{ $service->formattedPrice() }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="doctor_id" class="block text-sm font-medium">2. Válassz orvost</label>
            <select id="doctor_id" name="doctor_id" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <p class="block text-sm font-medium mb-1">3. Válassz szabad időpontot</p>
            <x-todo>itt jelennek meg a szabad időpontok az orvos rendelési ideje és a meglévő foglalások alapján.</x-todo>
        </div>

        <button type="submit" class="rounded bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Foglalás</button>
    </form>
@endsection
