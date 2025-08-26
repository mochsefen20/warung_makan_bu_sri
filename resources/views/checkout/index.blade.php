<x-app-layout>
    <div class="container mx-auto px-6 py-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Checkout</h2>
        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="flex flex-col lg:flex-row gap-8">
                <div class="w-full lg:w-1/2 bg-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-4">1. Tentukan Metode Pemesanan</h3>
                    <div class="space-y-2">
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer">
                            <input type="radio" name="order_type" value="dine_in" class="form-radio" checked>
                            <span class="ms-3 font-medium">Makan di Tempat</span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer">
                            <input type="radio" name="order_type" value="delivery" class="form-radio">
                            <span class="ms-3 font-medium">Pesanan Antar</span>
                        </label>
                    </div>

                    {{-- Alamat Pengiriman (muncul jika Pesan Antar dipilih) --}}
                    <div id="shipping_address_wrapper" class="mt-4" style="display: none;">
                        <label for="shipping_address" class="block text-gray-700 font-bold mb-2">Alamat Pengiriman</label>
                        <textarea name="shipping_address" id="shipping_address" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">{{ old('shipping_address') }}</textarea>
                    </div>

                    <hr class="my-6">

                    <h3 class="text-lg font-bold mb-4">2. Pilih Metode Pembayaran</h3>
                    <div class="space-y-2">
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer">
                            <input type="radio" name="payment_method" value="cash" class="form-radio" checked>
                            <span class="ms-3 font-medium">Cash (Tunai)</span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" class="form-radio">
                            <span class="ms-3 font-medium">Cash on Delivery (COD)</span>
                        </label>
                         <label class="flex items-center p-3 border rounded-lg cursor-pointer">
                            <input type="radio" name="payment_method" value="transfer_bank" class="form-radio">
                            <span class="ms-3 font-medium">Transfer Bank</span>
                        </label>
                         <label class="flex items-center p-3 border rounded-lg cursor-pointer">
                            <input type="radio" name="payment_method" value="qris" class="form-radio">
                            <span class="ms-3 font-medium">QRIS</span>
                        </label>
                    </div>
                </div>

                <div class="w-full lg:w-1/2">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <h3 class="text-lg font-bold mb-4">Ringkasan Pesanan</h3>
                        @foreach ($cartItems as $item)
                            <div class="flex justify-between items-center mb-2">
                                <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                                <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <hr class="my-4">
                        <div class="flex justify-between items-center font-bold text-xl">
                            <span>Total</span>
                            <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                        <button type="submit" class="mt-6 w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded">
                            Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Script sederhana untuk menampilkan/menyembunyikan alamat pengiriman
        document.querySelectorAll('input[name="order_type"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                if (this.value === 'delivery') {
                    document.getElementById('shipping_address_wrapper').style.display = 'block';
                    document.getElementById('shipping_address').required = true;
                } else {
                    document.getElementById('shipping_address_wrapper').style.display = 'none';
                    document.getElementById('shipping_address').required = false;
                }
            });
        });
    </script>
</x-app-layout>