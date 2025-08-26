<x-app-layout>
    <div class="container mx-auto px-6 py-8">
        <div class="bg-white p-8 rounded-lg shadow-lg text-center">
            <h2 class="text-3xl font-bold text-green-600 mb-4">Pesanan Berhasil Dibuat!</h2>
            <p class="text-gray-700 mb-2">Terima kasih telah memesan. Pesanan Anda sedang kami proses.</p>
            <p class="text-gray-700 mb-6">Kode Pesanan Anda: <span class="font-bold text-lg">{{ $order->order_code }}</span></p>

            <div class="border-t pt-6">
                <h3 class="text-xl font-bold mb-2">Instruksi Selanjutnya</h3>
                <p class="text-gray-600">
                    Silakan lakukan pembayaran sesuai metode yang Anda pilih. Jika Anda memilih transfer, unggah bukti pembayaran melalui halaman Riwayat Pesanan di dashboard Anda.
                </p>
                <a href="{{ route('home') }}" class="inline-block mt-6 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                    Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
</x-app-layout>