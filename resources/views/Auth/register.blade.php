@extends('layouts.auth')

@section('title', 'Create admin')

@section('content')
    <span class="eyebrow text-center">Admin</span>
    <h2 class="display mt-2 text-center mb-4">Create New Admin</h2>

    @session('error')
        <p class="alert error-back">{{ $value }}</p>
    @endsession

    @session('success')
        <p class="alert alert-success">{{ $value }}</p>
    @endsession

    <form method="POST" action="{{ route('admin.register.submit') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-4">
            <label class="form-label" for="Name">Name : </label>
            <input type="text" class="input form-control @error('name') border border-danger @enderror" id="Name"
                name="name" value="{{ old('name') }}">
        </div>

        @error('name')
            <p class="alert error-back">{{ $message }}</p>
        @enderror

        <div class="form-group mb-4">
            <label class="form-label" for="email">Email : </label>
            <input type="text" class="input form-control @error('email') border border-danger @enderror" id="email"
                name="email" value="{{ old('email') }}">
        </div>

        @error('email')
            <p class="alert error-back">{{ $message }}</p>
        @enderror

        <div class="form-group mb-4">
            <label class="form-label" for="email">Gender : </label>
            <select name="gender" id="Gender" class="form-select @error('gender') border border-danger @enderror">
                <option value="" @selected(old('gender') == '') hidden></option>
                <option value="male" @selected(old('gender') == 'male')>Male</option>
                <option value="female" @selected(old('gender') == 'female')>Female</option>
            </select>
        </div>

        @error('gender')
            <p class="alert error-back">{{ $message }}</p>
        @enderror

        <div class="form-group mb-4">
            <label class="form-label" for="Photo">Profile photo : </label>
            <input type="file" id="Photo" class="input form-control" name="photo">
        </div>

        @error('photo')
            <p class="alert error-back">{{ $message }}</p>
        @enderror

        <div class="form-group mb-4">
            <label class="form-label" for="password">Password :</label>
            <div class="password-input">
                <input type="password" class="input form-control @error('password') border border-danger @enderror"
                    id="password" name="password">
                <button type="button"><i class="fa-solid fa-eye"></i></button>
            </div>
        </div>

        @error('password')
            <p class="alert error-back">{{ $message }}</p>
        @enderror

        <button class="btn w-100 btn-submit">Add admin</button>
    </form>
@endsection
