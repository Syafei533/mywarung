@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pengguna</h1>
        <a href="{{ route('users.create') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-sm font-medium transition">+ Tambah Pengguna</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="p-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 border-b border-gray-200">
                        <th class="text-left py-3 whitespace-nowrap">Nama</th>
                        <th class="text-left py-3 whitespace-nowrap">Email</th>
                        <th class="text-left py-3 whitespace-nowrap">Role</th>
                        <th class="text-left py-3 whitespace-nowrap">Telepon</th>
                        <th class="text-right py-3 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b border-gray-50">
                            <td class="py-3 font-medium">{{ $user->name }}</td>
                            <td class="py-3 text-gray-500">{{ $user->email }}</td>
                            <td class="py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-green-100 text-green-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="py-3 text-gray-500">{{ $user->phone ?? '-' }}</td>
                            <td class="py-3 text-right">
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 text-sm bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">Akun sendiri</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
@endsection
