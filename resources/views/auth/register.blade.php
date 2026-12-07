@extends('layouts.app')

@section('title', __('messages.create_account'))

@section('content')
<h1 class="mb-4">{{ __('messages.create_account') }}</h1>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">{{ __('messages.name') }}</label>
                <input id="name" name="name" type="text" autocomplete="given-name" required
                       class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="surname" class="form-label">{{ __('messages.surname') }}</label>
                <input id="surname" name="surname" type="text" autocomplete="family-name" required
                       class="form-control @error('surname') is-invalid @enderror" value="{{ old('surname') }}">
                @error('surname')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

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
                <input id="password" name="password" type="password" autocomplete="new-password" required
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">{{ __('messages.password_confirmation') }}</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                       class="form-control @error('password_confirmation') is-invalid @enderror">
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button class="btn btn-primary">{{ __('messages.create_account') }}</button>
        </form>
    </div>
</div>
@endsection
