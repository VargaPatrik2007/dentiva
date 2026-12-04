<nav class="mb-6 flex flex-wrap gap-2 text-sm">
    <a href="{{ route('admin.dashboard') }}" class="rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">Áttekintés</a>
    <a href="{{ route('admin.services.index') }}" class="rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">Szolgáltatások</a>
    <a href="{{ route('admin.patients.index') }}" class="rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">Páciensek</a>
    <a href="{{ route('admin.appointments.index') }}" class="rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">Foglalások</a>
    <a href="{{ route('admin.working-hours.index') }}" class="rounded border border-slate-300 bg-white px-3 py-1.5 hover:bg-slate-100">Rendelési idők</a>
</nav>
