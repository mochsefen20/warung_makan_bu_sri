@extends('layouts.admin')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Detail Pesanan: {{ $order->order_code }}</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Detail & Item --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-lg">
            {{-- Detail Pesanan --}}
            <div class="grid grid-cols-2 gap-4 mb-6 pb-6 border-b">
                <div><strong>Pelanggan:</strong> {{ $order->user->name }}</div>
                <div><strong>Metode Pesanan:</strong> {{ $order->order_type == 'dine_in' ? 'Makan di Tempat' : 'Pesanan Antar' }}</div>
                <div><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y H:i') }}</div>
                <div><strong>Metode Pembayaran:</strong> {{ strtoupper($order->payment_method) }}</div>
                @if($order->order_type == 'delivery')
                    <div class="col-span-2"><strong>Alamat Kirim:</strong> {{ $order->shipping_address }}</div>
                @endif
            </div>

            {{-- Item yang Dipesan --}}
            <h3 class="text-lg font-bold mb-4">Item yang Dipesan</h3>
            <table class="w-full table-auto mb-6">
                <tbody>
                    @foreach ($order->details as $detail)
                        <tr>
                            <td class="border px-4 py-2">{{ $detail->product->name }}</td>
                            <td class="border px-4 py-2 text-center">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="border px-4 py-2 text-right">Rp {{ number_format($detail->quantity * $detail->price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold bg-gray-100">
                        <td colspan="2" class="border px-4 py-2 text-right">Total:</td>
                        <td class="border px-4 py-2 text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Kolom Kanan: Aksi & Status --}}
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <h3 class="text-lg font-bold mb-4">Status & Aksi</h3>
            <p class="mb-4">Status Saat Ini: 
                <span class="font-bold px-2 py-1 text-sm rounded-full bg-blue-100 text-blue-800">
                    {{ str_replace('_', ' ', Str::title($order->status)) }}
                </span>
            </p>

            {{-- Tampilkan Bukti Pembayaran Jika Ada --}}
            @if($order->payment_proof)
            <div class="mb-4 border-t pt-4">
                <h4 class="font-bold mb-2">Bukti Pembayaran:</h4>
                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank">
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="max-w-full rounded shadow">
                </a>
            </div>
            @endif

            {{-- Form Ubah Status --}}
            <div class="border-t pt-4">
                <h4 class="font-bold mb-2">Ubah Status Pesanan</h4>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    <select name="status" class="w-full border rounded p-2 mb-2">
                        {{-- Opsi status akan muncul sesuai alur --}}
                        @if($order->status == 'menunggu_konfirmasi')
                            <option value="pesanan_disiapkan">Konfirmasi & Siapkan Pesanan</option>
                        @elseif($order->status == 'pesanan_disiapkan')
                            @if($order->order_type == 'dine_in')
                                <option value="siap_disajikan">Siap Disajikan</option>
                            @else
                                <option value="sedang_diantar">Sedang Diantar</option>
                            @endif
                        @elseif(in_array($order->status, ['siap_disajikan', 'sedang_diantar']))
                            <option value="selesai">Pesanan Selesai</option>
                        @endif
                            <option value="dibatalkan">Batalkan Pesanan</option>
                    </select>
                    <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update Status</button>
                </form>
            </div>
        </div>
    </div>
@endsection