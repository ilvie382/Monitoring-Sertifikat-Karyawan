@extends('layouts.app')

@section('title', 'User dashboard')

@section('content')
<div class="pelatihan-container">
    <div class="card">
        <div class="card-header bg-primary text-white">
        <h1 class="page-title">Dashboard</h1>
        </div>
        <div class="card-body">
            <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
            <h5>Total sertifikat yang telah Anda input: {{ $totalSertifikat }}</h5>
        </div>
    </div>
</div>
@endsection
