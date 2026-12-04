@extends('layouts.app')
@section('title', 'Edit User - Aswana Hidroponik')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-2xl shadow-sm border border-emerald-100">
    <h1 class="text-xl font-bold text-emerald-800 mb-4">Edit Data User</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Nama Pengguna</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3 py-2 border rounded-lg">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Peran</label>
            <select name="role" class="w-full px-3 py-2 border rounded-lg">
                <option value="pekerja" {{ old('role', $user->role) === 'pekerja' ? 'selected' : '' }}>Pekerja</option>
                <option value="owner" {{ old('role', $user->role) === 'owner' ? 'selected' : '' }}>Owner</option>
            </select>
            @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password Baru <span class="text-xs text-slate-400">(Kosongkan jika tidak ingin mengganti)</span></label>
            <input type="password" name="password" class="w-full px-3 py-2 border rounded-lg">
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg">Perbarui</button>
            <a href="{{ route('users.index') }}" class="text-slate-600 hover:underline text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection