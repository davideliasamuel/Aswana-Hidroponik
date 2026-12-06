@extends('layouts.app')

@section('title', 'Edit Item - Aswana Hidroponik')
@section('screen', 'Edit Item')
@section('back', route('inventory.index'))

@section('content')
@include('inventory._styles')

<div class="inv">
    <p class="inv-note">
        Stok saat ini: <strong>{{ $item->stock }} {{ $item->unit }}</strong>. Ubah stok lewat menu Mutasi Stok.
    </p>

    <form action="{{ route('inventory.update', $item) }}" method="POST" class="inv-form">
        @csrf
        @method('PUT')
        @include('inventory._form')
    </form>
</div>
@endsection