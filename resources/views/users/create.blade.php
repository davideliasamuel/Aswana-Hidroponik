@extends('layouts.app')
@section('title', 'Tambah User - Aswana Hidroponik')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-2xl shadow-sm border border-emerald-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-4">Tambah User Baru</h1>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Pengguna</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 border rounded-lg">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Peran</label>
            <select name="role" class="w-full px-3 py-2 border rounded-lg">
                <option value="pekerja" {{ old('role') === 'pekerja' ? 'selected' : '' }}>Pekerja</option>
                <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Owner</option>
            </select>
            @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full px-3 py-2 border rounded-lg">
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg">Simpan</button>
            <a href="{{ route('users.index') }}" class="text-slate-600 hover:underline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection