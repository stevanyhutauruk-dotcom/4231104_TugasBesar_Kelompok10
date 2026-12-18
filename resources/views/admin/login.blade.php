@extends('layouts.guest')
@section('title', 'Login')
@section('content')
<div class="card mx-auto" style="max-width:400px">
    <form method="post" action="{{ route('login') }}" class="card-body">
        @csrf
        <h1 class="h4 mb-3">Login Admin</h1>
        @error('username') <div class="alert alert-danger">{{ $message }}</div> @enderror
        <label class="form-label" for="username">Username</label>
        <input class="form-control mb-3" id="username" name="username" value="{{ old('username') }}" required autofocus>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-3" type="password" id="password" name="password" required>
        <button class="btn btn-primary w-100">Masuk</button>
    </form>
</div>
@endsection
