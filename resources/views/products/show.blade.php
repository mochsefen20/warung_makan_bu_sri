<x-app-layout>
    <div class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            {{-- Kolom Gambar --}}
            <div>
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-cover rounded-xl shadow-lg">
            </div>

            {{-- Kolom Detail & Aksi --}}
            <div class="flex flex-col justify-center">
                <span class="text-sm font-semibold text-brand-primary">{{ optional($product->category)->name }}</span>
                <h1 class="text-4xl font-poppins font-bold text-brand-dark mt-2">{{ $product->name }}</h1>

                <p class="text-3xl font-poppins font-bold text-brand-accent mt-4">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <div class="mt-6 border-t pt-6">
                    <h2 class="text-lg font-semibold text-brand-dark mb-2">Deskripsi</h2>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $product->description }}
                    </p>
                </div>

                <div class="mt-6">
                    @if ($product->stock > 0)
                        <span class="text-sm font-semibold text-green-600">Stok Tersedia: {{ $product->stock }}</span>
                    @else
                        <span class="text-sm font-semibold text-red-600">Stok Habis</span>
                    @endif
                </div>

                {{-- Tombol Aksi --}}
                <div class="mt-8">
                    @if ($product->stock > 0)
                        @auth
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-center bg-brand-accent text-white py-3 px-6 rounded-lg hover:bg-brand-accent-dark transition-colors font-semibold text-lg">
                                    + Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center bg-gray-300 text-gray-700 py-3 px-6 rounded-lg hover:bg-gray-400 transition-colors font-semibold text-lg">
                                Login untuk Membeli
                            </a>
                        @endauth
                    @else
                         <button class="w-full text-center bg-gray-400 text-white py-3 px-6 rounded-lg cursor-not-allowed font-semibold text-lg" disabled>
                            Stok Habis
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>