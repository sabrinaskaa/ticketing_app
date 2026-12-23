<x-layouts.admin title="History Pembelian">
    <main class="p-5 lg:p-7 space-y-6"><div><h1 class="font-bold text-3xl">History Pembelian</h1><p class="text-base-content/60 mt-2">Data pemesanan contoh dari Module 3 (tampilan baca saja).</p></div>
    <div class="overflow-x-auto ticketing-table-card bg-base-100 rounded-xl border border-base-300"><table class="table ticketing-table"><thead><tr><th>#</th><th>Pembeli</th><th>Event</th><th>Tanggal order</th><th>Tiket</th><th>Total</th></tr></thead><tbody>
        @forelse ($orders as $order)<tr><td>{{ $order->id }}</td><td>{{ $order->user?->name }}</td><td>{{ $order->event?->judul }}</td><td>{{ $order->order_date->format('d/m/Y H:i') }}</td><td>@foreach ($order->detailOrders as $detail) {{ ucfirst($detail->tiket?->tipe ?? '-') }} × {{ $detail->jumlah }}<span class="block"></span> @endforeach</td><td>Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="6">Belum ada riwayat.</td></tr>@endforelse
    </tbody></table></div></main>
</x-layouts.admin>
