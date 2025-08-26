<div class="bg-white rounded-xl shadow-lg overflow-hidden transition-transform transform hover:-translate-y-2 duration-300">
    {{-- Gambar produk yang bisa diklik --}}
    <a href="{{ route('products.show', $product) }}">
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
    </a>
    
    <div class="p-4 flex flex-col justify-between h-60"> {{-- Menambah flexbox untuk tata letak yang lebih baik --}}
        <div>
            <span class="text-sm text-gray-500">{{ $product->category->name }}</span>

            {{-- BAGIAN YANG DIPERBAIKI: Nama dan Harga dipisah --}}
            <h3 class="text-lg font-poppins font-bold mt-1 truncate text-stone-800">
                <a href="{{ route('products.show', $product) }}" class="hover:text-brand-accent transition-colors">
                    {{ $product->name }}  {{-- <-- Nama produk ditampilkan di sini --}}
                </a>
            </h3>

            <p class="text-stone-700 font-semibold text-lg mt-2">
                Rp {{ number_format($product->price, 0, ',', '.') }} {{-- <-- Harga berada di tag <p> terpisah di luar <h3> --}}
            </p>
        </div>

        <div class="mt-4">
            @auth
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    {{-- Saya sesuaikan warnanya agar konsisten dengan palet brand kita --}}
                    <button type="submit" class="w-full text-center bg-brand-accent text-white py-2 px-4 rounded-lg hover:bg-brand-accent-dark transition-colors font-semibold">
                        + Keranjang
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block w-full text-center bg-gray-200 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors font-semibold">
                    Login untuk Membeli
                </a>
            @endauth
        </div>
    </div>
</div>