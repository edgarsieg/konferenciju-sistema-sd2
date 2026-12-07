@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
<h1 class="mb-4">{{ __('messages.login') }}</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">{{ __('messages.email') }}</label>
                <input id="email" name="email" type="email" autocomplete="email" required
                       class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ __('messages.password') }}</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">{{ __('messages.login') }}</button>
        </form>
    </div>
</div>
@endsection
