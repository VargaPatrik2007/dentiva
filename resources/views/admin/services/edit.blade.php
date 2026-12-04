@extends('layouts.app')

@section('title', 'Szolgáltatás módosítása')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Szolgáltatás módosítása: {{ $service->name }}</h1>

    <x-todo>űrlap a szolgáltatás adatainak módosításához, törlés gomb.</x-todo>
@endsection
