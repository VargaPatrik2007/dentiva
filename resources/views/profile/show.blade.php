@extends('layouts.app')

@section('title', 'Adataim')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Adataim</h1>

    <dl class="rounded border border-slate-200 bg-white p-6 grid gap-3 sm:grid-cols-[10rem_1fr]">
        <dt class="font-medium">Név</dt><dd>{{ $user->name }}</dd>
        <dt class="font-medium">Email</dt><dd>{{ $user->email }}</dd>
        <dt class="font-medium">Telefon</dt><dd>{{ $user->phone ?? '–' }}</dd>
    </dl>

    <div class="mt-6">
        <x-todo>az adatok módosítása.</x-todo>
    </div>
@endsection
