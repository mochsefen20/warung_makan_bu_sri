@extends('layouts.admin')

@section('content')
    <h2 class="text-2xl font-poppins font-bold mb-6">Laporan Keuangan</h2>

    {{-- Kotak Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        {{-- Total Pemasukan --}}
        <div class="bg-green-100 p-6 rounded-lg shadow-lg">
            <h3 class="text-lg font-bold text-green-800">Total Pemasukan</h3>
            <p class="text-3xl font-poppins font-bold text-green-600 mt-2">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </p>
        </div>
        {{-- Total Pengeluaran --}}
        <div class="bg-red-100 p-6 rounded-lg shadow-lg">
            <h3 class="text-lg font-bold text-red-800">Total Pengeluaran</h3>
            <p class="text-3xl font-poppins font-bold text-red-600 mt-2">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </p>
        </div>
        {{-- Laba Bersih --}}
        <div class="bg-blue-100 p-6 rounded-lg shadow-lg">
            <h3 class="text-lg font-bold text-blue-800">Laba Bersih</h3>
            <p class="text-3xl font-poppins font-bold text-blue-600 mt-2">
                Rp {{ number_format($labaBersih, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Tabel Detail Transaksi --}}
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-lg font-bold mb-4">Rincian Transaksi</h3>
        <table class="w-full table-auto">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 text-left">Tanggal</th>
                    <th class="px-4 py-2 text-left">Deskripsi</th>
                    <th class="px-4 py-2 text-center">Tipe</th>
                    <th class="px-4 py-2 text-right">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td class="border-b px-4 py-2">{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                        <td class="border-b px-4 py-2">{{ $transaction->description }}</td>
                        <td class="border-b px-4 py-2 text-center">
                            @if ($transaction->type == 'pemasukan')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-200 text-green-800">
                                    Pemasukan
                                </span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-200 text-red-800">
                                    Pengeluaran
                                </span>
                            @endif
                        </td>
                        <td class="border-b px-4 py-2 text-right font-medium {{ $transaction->type == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">Belum ada transaksi tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </div>
@endsection