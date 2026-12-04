@extends('layouts.app')

@section('title', 'Páciens módosítása')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Páciens módosítása: {{ $patient->name }}</h1>

    <x-todo>űrlap: név, email, telefon módosítása, páciens törlése.</x-todo>
@endsection
