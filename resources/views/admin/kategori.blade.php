<x-layouts.admin title="Manajemen Kategori">
    <main class="p-5 lg:p-7 space-y-6"><div><h1 class="font-bold text-3xl">Manajemen Kategori</h1><p class="text-base-content/60 mt-2">Data kategori dari Module 3 (tampilan baca saja).</p></div>
    <div class="overflow-x-auto ticketing-table-card bg-base-100 rounded-xl border border-base-300"><table class="table ticketing-table"><thead><tr><th>#</th><th>Nama kategori</th><th>Jumlah event</th></tr></thead><tbody>
        @forelse ($kategoris as $kategori)<tr><td>{{ $kategori->id }}</td><td>{{ $kategori->nama }}</td><td>{{ $kategori->events_count }}</td></tr>@empty<tr><td colspan="3">Belum ada data kategori.</td></tr>@endforelse
    </tbody></table></div></main>
</x-layouts.admin>
