@extends('layouts.app')

@section('title', 'Új szolgáltatás')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Új szolgáltatás</h1>

    <x-todo>űrlap: név, leírás, időtartam (perc), ár (Ft), aktív-e.</x-todo>
@endsection
