@extends('layouts.app')

@section('title', 'Tambah Item - Aswana Hidroponik')

@section('content')
<h1 class="mb-5 text-2xl font-bold text-emerald-800">Tambah Item Inventaris</h1>

<div class="max-w-2xl rounded-lg border border-emerald-100 bg-white p-6 shadow-sm">
    <form action="{{ route('inventory.store') }}" method="POST">
        @csrf
        @include('inventory._form')
    </form>
</div>
@endsection