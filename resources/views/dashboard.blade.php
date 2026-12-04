@extends('layouts.app')
@section('title', 'Dashboard - Aswana Hidroponik')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100">
    <h1 class="text-xl font-bold text-emerald-800">Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p class="text-sm text-slate-600 mt-1">Anda masuk sebagai <span class="font-semibold uppercase">{{ auth()->user()->role }}</span>.</p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
            <p class="text-xs text-emerald-700 font-medium">Total Pengguna</p>
            <p class="text-2xl font-bold text-emerald-900 mt-1">{{ $totalUsers }}</p>
        </div>
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
            <p class="text-xs text-amber-700 font-medium">Akun Owner</p>
            <p class="text-2xl font-bold text-amber-900 mt-1">{{ $totalOwner }}</p>
        </div>
        <div class="p-4 rounded-xl bg-sky-50 border border-sky-200">
            <p class="text-xs text-sky-700 font-medium">Akun Pekerja Kebun</p>
            <p class="text-2xl font-bold text-sky-900 mt-1">{{ $totalPekerja }}</p>
        </div>
    </div>

    @if(auth()->user()->role === 'owner')
        <div class="mt-6">
            <a href="{{ route('users.index') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Kelola Data User &rarr;
            </a>
        </div>
    @endif
</div>
@endsection