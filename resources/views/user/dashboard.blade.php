<x-layouts.guest title="Dashboard Pembeli">
    <div class="max-w-5xl mx-auto px-5 py-10 space-y-6">
        <div class="flex justify-between flex-wrap items-center gap-4"><div><h1 class="font-bold text-3xl">Dashboard Pembeli</h1><p class="text-base-content/70">Halo, {{ auth()->user()->name }}. Lihat contoh event yang tersedia.</p></div><div class="flex gap-2"><a href="{{ route('user.history') }}" class="btn btn-primary btn-sm">Riwayat Saya</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-error btn-sm">Logout</button></form></div></div>
        <div class="grid md:grid-cols-2 gap-4">@forelse ($events as $event)<div class="card ticketing-event-card bg-base-100 shadow-sm"><div class="card-body"><span class="badge ticketing-badge">{{ $event->kategori?->nama }}</span><h2 class="card-title">{{ $event->judul }}</h2><p>{{ $event->lokasi }} • {{ $event->tanggal_waktu->format('d M Y') }}</p><p class="text-primary font-semibold">Mulai Rp {{ number_format((float) ($event->tikets->min('harga') ?? 0), 0, ',', '.') }}</p></div></div>@empty<p>Belum ada event.</p>@endforelse</div>
        <div class="alert alert-info">Pemesanan tiket belum disertakan karena berada di modul setelah Module 5.</div>
    </div>
</x-layouts.guest>
