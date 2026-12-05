@extends('layouts.app')

@section('title', $heading . ' - Aswana Hidroponik')
@section('page', $heading)

@section('content')
    <div class="card empty">
        <span class="soft-icon" style="background: rgba(46,125,91,.12); color: var(--green600)">
            <x-icon :name="$icon ?? 'box'" />
        </span>
        <h3>{{ $heading }}</h3>
        <p>{{ $message }}</p>
    </div>
@endsection
