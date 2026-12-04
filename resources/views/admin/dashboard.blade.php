@extends('layouts.app')

@section('title', 'Admin felület')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Áttekintés</h1>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Páciensek</p>
            <p class="text-3xl font-semibold">{{ $patientCount }}</p>
        </div>
        <div class="rounded border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Szolgáltatások</p>
            <p class="text-3xl font-semibold">{{ $serviceCount }}</p>
        </div>
        <div class="rounded border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Közelgő foglalások</p>
            <p class="text-3xl font-semibold">{{ $upcomingAppointmentCount }}</p>
        </div>
    </div>
@endsection
