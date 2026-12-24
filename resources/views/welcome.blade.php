<x-layouts.guest title="Beranda | WBK Ticketing">
    <section class="max-w-6xl mx-auto px-5 py-12">
        <div class="mb-9"><div class="badge badge-outline mb-3">WBK 2026 • Ticketing App</div><h1 class="font-bold text-4xl sm:text-5xl">Temukan event yang menarik.</h1><p class="text-base-content/65 mt-3">Daftar event contoh dari Module 3 Seeder. Fitur pencarian, pembelian, dan CRUD tersedia pada modul berikutnya.</p></div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($events as $event)
                <div class="card bg-base-100 shadow-sm border border-base-300 overflow-hidden">
                    <figure><img src="{{ asset($event->gambar ?? 'images/konser.jpeg') }}" alt="{{ $event->judul }}" class="h-36 w-full object-cover"></figure>
                    <div class="card-body gap-3"><div class="badge badge-outline">{{ $event->kategori?->nama }}</div><h2 class="card-title">{{ $event->judul }}</h2><p class="text-sm text-base-content/70">{{ $event->deskripsi }}</p><p class="text-sm">📍 {{ $event->lokasi }}</p><p class="text-sm">📅 {{ $event->tanggal_waktu->format('d M Y, H:i') }}</p><p class="font-bold text-primary">Mulai Rp {{ number_format((float) ($event->tikets->min('harga') ?? 0), 0, ',', '.') }}</p></div>
                </div>
            @empty <div class="alert">Belum ada event. Jalankan <code>php artisan db:seed</code>.</div> @endforelse
        </div>
    </section>
</x-layouts.guest>
