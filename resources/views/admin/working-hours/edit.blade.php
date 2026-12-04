@extends('layouts.app')

@section('title', 'Rendelési idő módosítása')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Rendelési idő módosítása</h1>

    <x-todo>űrlap a rendelési idő módosításához, törlés gomb.</x-todo>
@endsection
