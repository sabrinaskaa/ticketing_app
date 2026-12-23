<x-layouts.guest title="Riwayat Pembelian">
    <div class="max-w-5xl mx-auto px-5 py-10 space-y-6"><div class="flex justify-between items-center gap-3"><h1 class="font-bold text-3xl">Riwayat Pembelian</h1><a href="{{ route('user.dashboard') }}" class="btn btn-primary btn-sm">Kembali</a></div>
    <div class="overflow-x-auto ticketing-table-card bg-base-100 rounded-xl shadow-sm"><table class="table ticketing-table"><thead><tr><th>Event</th><th>Tanggal</th><th>Tiket</th><th>Total</th></tr></thead><tbody>@forelse ($orders as $order)<tr><td>{{ $order->event?->judul }}</td><td>{{ $order->order_date->format('d/m/Y') }}</td><td>@foreach ($order->detailOrders as $detail) {{ ucfirst($detail->tiket?->tipe ?? '-') }} × {{ $detail->jumlah }}<span class="block"></span> @endforeach</td><td>Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="4">Belum ada pembelian.</td></tr>@endforelse</tbody></table></div>
    </div>
</x-layouts.guest>
