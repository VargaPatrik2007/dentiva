{{-- Jelzi, hogy az oldal egy része még fejlesztés alatt áll. Használat: <x-todo>Ide jön az űrlap.</x-todo> --}}
<div class="rounded border-2 border-dashed border-amber-300 bg-amber-50 px-4 py-6 text-amber-800">
    <strong>Fejlesztés alatt:</strong> {{ $slot }}
</div>
