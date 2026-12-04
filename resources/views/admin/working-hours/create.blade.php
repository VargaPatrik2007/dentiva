@extends('layouts.app')

@section('title', 'Új rendelési idő')

@section('content')
    @include('admin.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Új rendelési idő</h1>

    <x-todo>űrlap: orvos, nap, kezdés és befejezés időpontja.</x-todo>
@endsection
