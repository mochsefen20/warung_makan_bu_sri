<x-app-layout>
    <div class="container mx-auto px-6 py-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Detail Pesanan: {{ $order->order_code }}</h2>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-lg">
            {{-- Detail Pesanan --}}
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div><strong>Status:</strong> <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ str_replace('_', ' ', Str::title($order->status)) }}</span></div>
                <div><strong>Metode Pemesanan:</strong> {{ $order->order_type == 'dine_in' ? 'Makan di Tempat' : 'Pesanan Antar' }}</div>
                <div><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y H:i') }}</div>
                <div><strong>Metode Pembayaran:</strong> {{ strtoupper($order->payment_method) }}</div>
                @if($order->order_type == 'delivery')
                    <div class="col-span-2"><strong>Alamat Kirim:</strong> {{ $order->shipping_address }}</div>
                @endif
            </div>

            {{-- Item yang Dipesan --}}
            <h3 class="text-lg font-bold border-t pt-4 mb-4">Item yang Dipesan</h3>
            <table class="w-full table-auto mb-6">
                <tbody>
                    @foreach ($order->details as $detail)
                        <tr>
                            <td class="border px-4 py-2">{{ $detail->product->name }}</td>
                            <td class="border px-4 py-2 text-center">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="border px-4 py-2 text-right">Rp {{ number_format($detail->quantity * $detail->price, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="font-bold">
                        <td colspan="2" class="border px-4 py-2 text-right">Total:</td>
                        <td class="border px-4 py-2 text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            {{-- Fitur Upload Bukti Bayar --}}
            @if(in_array($order->payment_method, ['transfer_bank', 'qris']) && $order->status == 'menunggu_konfirmasi')
                <div class="border-t pt-4">
                    <h3 class="text-lg font-bold mb-4">Unggah Bukti Pembayaran</h3>
                    @if($order->payment_proof)
                         <div class="mb-4">
                            <p class="mb-2">Anda sudah mengunggah bukti pembayaran:</p>
                            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="max-w-xs rounded">
                         </div>
                    @else
                        <form action="{{ route('my-orders.upload-proof', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="payment_proof" required>
                            <button type="submit" class="mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Unggah
                            </button>
                        </form>
                        @error('payment_proof')
                            <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>