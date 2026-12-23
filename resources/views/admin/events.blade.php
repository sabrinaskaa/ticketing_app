<x-layouts.admin title="Manajemen Event">
    <main class="p-5 lg:p-7 space-y-6"><div><h1 class="font-bold text-3xl">Manajemen Event</h1><p class="text-base-content/60 mt-2">Data event dari Module 3 (tampilan baca saja).</p></div>
    <div class="overflow-x-auto ticketing-table-card bg-base-100 rounded-xl border border-base-300"><table class="table ticketing-table"><thead><tr><th>#</th><th>Event</th><th>Kategori</th><th>Lokasi</th><th>Tanggal</th><th>Tiket</th></tr></thead><tbody>
        @forelse ($events as $event)<tr><td>{{ $event->id }}</td><td class="font-medium">{{ $event->judul }}</td><td>{{ $event->kategori?->nama }}</td><td>{{ $event->lokasi }}</td><td>{{ $event->tanggal_waktu->format('d/m/Y H:i') }}</td><td>{{ $event->tikets->count() }} jenis</td></tr>@empty<tr><td colspan="6">Belum ada data event.</td></tr>@endforelse
    </tbody></table></div></main>
</x-layouts.admin>
