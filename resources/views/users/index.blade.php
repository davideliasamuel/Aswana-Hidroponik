@extends('layouts.app')

@section('title', 'Manajemen User - Aswana Hidroponik')
@section('page', 'Manajemen User')

@section('content')
    <div class="section-head">
        <div>
            <div class="section-title">Manajemen User</div>
            <div class="section-sub">Daftar akun Owner dan Pekerja Kebun.</div>
        </div>
        <div class="spacer"></div>
        <a href="{{ route('users.create') }}" class="btn sm">
            <x-icon name="plus" />
            Tambah
        </a>
    </div>

    <div class="card" style="padding: 2px 14px">
        @foreach ($users as $user)
            <div class="user-row">
                <div class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <div class="user-meta">
                    <b>{{ $user->name }}</b>
                    <small>
                        {{ ucfirst($user->role) }}
                        • {{ $user->created_at?->translatedFormat('d M Y') }}
                    </small>
                </div>
                <div class="user-actions">
                    <a href="{{ route('users.edit', $user) }}" class="pill line">Edit</a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST"
                        onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="pill red" style="border: 0; cursor: pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
