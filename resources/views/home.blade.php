@extends('layouts.app')

@section('title', 'Főoldal')

@section('content')
    <section class="py-10 text-center">
        <h1 class="text-3xl sm:text-4xl font-semibold text-slate-900">Foglalj fogorvosi időpontot pár kattintással</h1>
        <p class="mt-4 text-slate-600 max-w-2xl mx-auto">
            A Dentiva-val telefonálás nélkül foglalhatsz, módosíthatsz vagy mondhatsz le időpontot,
            és bármikor megnézheted a korábbi kezeléseidet.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('appointments.create') }}" class="rounded bg-sky-700 px-5 py-2.5 text-white hover:bg-sky-800">Időpontot foglalok</a>
            <a href="{{ route('services.index') }}" class="rounded border border-slate-300 bg-white px-5 py-2.5 hover:bg-slate-100">Szolgáltatások</a>
        </div>
    </section>
@endsection
