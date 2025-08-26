<x-app-layout>
    <div class="container mx-auto px-6 py-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Keranjang Belanja Anda</h2>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-lg">
            @if ($cartItems->count() > 0)
                <table class="w-full table-auto">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left">Produk</th>
                            <th class="px-4 py-2 text-center">Harga</th>
                            <th class="px-4 py-2 text-center">Kuantitas</th>
                            <th class="px-4 py-2 text-right">Subtotal</th>
                            <th class="px-4 py-2 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cartItems as $item)
                            <tr>
                                <td class="border px-4 py-2 flex items-center">
                                    <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="h-16 w-16 object-cover mr-4">
                                    {{ $item->product->name }}
                                </td>
                                <td class="border px-4 py-2 text-center">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                <td class="border px-4 py-2 text-center">
                                    {{-- FORM UNTUK UPDATE KUANTITAS --}}
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex justify-center items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-20 text-center border rounded">
                                        <button type="submit" class="ml-2 bg-blue-500 hover:bg-blue-700 text-white text-xs font-bold py-1 px-2 rounded">Update</button>
                                    </form>
                                </td>
                                <td class="border px-4 py-2 text-right">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                                <td class="border px-4 py-2 text-center">
                                    {{-- FORM UNTUK HAPUS ITEM --}}
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold" onclick="return confirm('Anda yakin ingin menghapus item ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="text-right mt-6">
                    <p class="text-xl font-bold">Total: Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
                    <a href="{{ route('checkout.index') }}" class="inline-block mt-4 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                        Lanjut ke Checkout
                    </a>                
                </div>
            @else
                <p class="text-center text-gray-600">Keranjang Anda masih kosong.</p>
            @endif
        </div>
    </div>
</x-app-layout>