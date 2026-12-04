@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <span class="eyebrow">Admin access</span>
    <h2 class="display my-2">Welcome back</h2>
    <p class="text-2">Sign in to manage the Smart Fix workshop.</p>

    @session('error')
        <p class="alert error-back">{{ $value }}</p>
    @endsession

    <form method="POST" action="{{ route('auth.login.submit') }}">
        @csrf
        <div class="form-group mb-4">
            <label class="form-label" for="email">Email : </label>
            <input type="text" class="input form-control @error('email') border border-danger @enderror" id="email"
                name="email" value="{{ old('email') }}">
        </div>

        @error('email')
            <p class="alert error-back">{{ $message }}</p>
        @enderror

        <div class="form-group mb-4">
            <label class="form-label" for="password">Password :</label>
            <div class="password-input">
                <input type="password" class="input form-control @error('password') border border-danger @enderror"
                    id="password" name="password">
                <button type="button" data-toggle-pw aria-label="Show password"><i class="fa-solid fa-eye"></i></button>
            </div>
        </div>

        @error('password')
            <p class="alert error-back">{{ $message }}</p>
        @enderror

        <div class="form-check mb-3">
            <input class="input form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label text-2" for="remember">Keep me signed in</label>
        </div>

        <button class="btn btn-submit w-100" type="submit">Sign in <i class="fa-solid fa-arrow-right ms-1"></i></button>
    </form>
@endsection
