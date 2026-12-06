@extends('layouts.app')

@section('title', 'Tambah Item - Aswana Hidroponik')
@section('screen', 'Tambah Item')
@section('back', route('inventory.index'))

@section('content')
@include('inventory._styles')

<div class="inv">
    <form action="{{ route('inventory.store') }}" method="POST" class="inv-form">
        @csrf
        @include('inventory._form')
    </form>
</div>
@endsection