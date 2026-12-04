@extends('layouts.app')

@section('title', 'Szolgáltatások')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Szolgáltatásaink</h1>

    <div class="grid gap-4 sm:grid-cols-2">
        @forelse ($services as $service)
            <article class="rounded border border-slate-200 bg-white p-5">
                <h2 class="font-semibold text-lg">{{ $service->name }}</h2>
                <p class="mt-1 text-slate-600">{{ $service->description }}</p>
                <p class="mt-3 text-sm text-slate-500">
                    {{ $service->duration_minutes }} perc · <span class="font-medium text-slate-800">{{ $service->formattedPrice() }}</span>
                </p>
            </article>
        @empty
            <p>Még nincs egy szolgáltatás sem.</p>
        @endforelse
    </div>
@endsection
