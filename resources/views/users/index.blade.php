@extends('layouts.app')
@section('title', 'Manajemen User - Aswana Hidroponik')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-xl font-bold text-emerald-800">Manajemen User</h1>
            <p class="text-xs text-slate-500">Daftar akun Owner dan Pekerja Kebun Aswana Hidroponik</p>
        </div>
        <a href="{{ route('users.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
            + Tambah User
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead>
                <tr class="bg-emerald-50 text-emerald-900 border-b">
                    <th class="py-3 px-4">No</th>
                    <th class="py-3 px-4">Nama Pengguna</th>
                    <th class="py-3 px-4">Peran</th>
                    <th class="py-3 px-4">Dibuat Pada</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($users as $index => $user)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4">{{ $index + 1 }}</td>
                    <td class="py-3 px-4 font-medium">{{ $user->name }}</td>
                    <td class="py-3 px-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $user->role === 'owner' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-slate-500">{{ $user->created_at?->format('d M Y') }}</td>
                    <td class="py-3 px-4 text-right space-x-2">
                        <a href="{{ route('users.edit', $user->id) }}" class="text-sky-600 hover:underline font-medium">Edit</a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection