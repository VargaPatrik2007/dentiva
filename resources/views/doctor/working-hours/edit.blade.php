@extends('layouts.app')

@section('title', 'Rendelési idő módosítása')

@section('content')
    @include('doctor.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Rendelési idő módosítása: {{ $workingHour->dayName() }}</h1>

    <x-todo>űrlap: kezdés és befejezés időpontjának módosítása, törlés.</x-todo>
@endsection
