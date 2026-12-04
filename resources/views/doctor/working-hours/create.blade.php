@extends('layouts.app')

@section('title', 'Új rendelési nap')

@section('content')
    @include('doctor.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Új rendelési nap</h1>

    <x-todo>űrlap: nap, kezdés és befejezés időpontja.</x-todo>
@endsection
