@extends('layouts.app')

@section ('title','Manage Account')
@section('content')
<div class="pelatihan-container">
@if(auth()->check())
    <h2>Manage Account</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('account.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="password">New Password (optional)</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Confirm New Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Account</button>
    </form>
@else
    <p>You need to <a href="{{ route('login') }}">log in</a> to access this page.</p>
@endif

</div>
@endsection

<style>
    .pelatihan-container {
    padding: 20px;
}
</style>
