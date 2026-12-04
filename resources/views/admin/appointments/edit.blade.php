@extends('layouts.app')

@section('title', 'Foglalás módosítása')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Foglalás módosítása</h1>

    <x-todo>űrlap: időpont, orvos, szolgáltatás, állapot módosítása, foglalás törlése.</x-todo>
@endsection
