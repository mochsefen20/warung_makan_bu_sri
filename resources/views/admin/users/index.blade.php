@extends('layouts.admin')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Manajemen User</h2>

    <div class="bg-white p-6 rounded-lg shadow-lg">
        <table class="w-full table-auto">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left">Nama</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Role</th>
                    <th class="px-4 py-2 text-center">Status</th>
                    <th class="px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td class="border px-4 py-2">{{ $user->name }}</td>
                        <td class="border px-4 py-2">{{ $user->email }}</td>
                        <td class="border px-4 py-2">{{ ucfirst($user->role) }}</td>
                        <td class="border px-4 py-2 text-center">
                            @if ($user->is_verified)
                                <span class="bg-green-500 text-white text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Terverifikasi</span>
                            @else
                                <span class="bg-yellow-500 text-white text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Belum Diverifikasi</span>
                            @endif
                        </td>
                        <td class="border px-4 py-2 text-center">
                            {{-- Tombol verifikasi hanya muncul jika user belum diverifikasi DAN bukan admin --}}
                            @if (!$user->is_verified && $user->role !== 'admin')
                                <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-xs">
                                        Verifikasi
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="border px-4 py-2 text-center">Belum ada user terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
         <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection