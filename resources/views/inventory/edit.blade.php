@extends('layouts.app')

@section('title', 'Edit Item - Aswana Hidroponik')

@section('content')
<h1 class="mb-1 text-2xl font-bold text-emerald-800">Edit Item Inventaris</h1>
<p class="mb-5 text-sm text-slate-500">
    Stok saat ini: <strong>{{ $item->stock }} {{ $item->unit }}</strong>
    (ubah lewat menu Mutasi Stok)
</p>

<div class="max-w-2xl rounded-lg border border-emerald-100 bg-white p-6 shadow-sm">
    <form action="{{ route('inventory.update', $item) }}" method="POST">
        @csrf
        @method('PUT')
        @include('inventory._form')
    </form>
</div>
@endsection