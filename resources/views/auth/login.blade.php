<x-layout>
    <x-slot name="title">
        {{ __('messages.login_register.login') }}
    </x-slot>
    <div class="auth-wrapper">
        <div class="auth-card">
            <img src="{{ asset('images/Dancelogo.png') }}" alt="Dance Fest" class="auth-logo">
            <h2>{{ __('messages.login_register.welcome') }}</h2>
            <p class="auth-subtitle">
                {{ __('messages.login_register.login_to_account') }}
            </p>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-envelope me-2"></i>
                        {{ __('messages.login_register.email') }}
                    </label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fa-solid fa-lock me-2"></i>
                        {{ __('messages.login_register.password')  }}
                    </label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                @error('auth')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                @enderror
                <button type="submit" class="btn btn-event w-100">
                    {{ __('messages.login_register.login_button') }}
                </button>
            </form>

            <div class="auth-footer">
                <em>{{ __('messages.login_register.not_registered') }}</em>
                <a href="{{ route('register') }}">
                    {{ __('messages.login_register.register_here') }}
                </a>
            </div>
        </div>
    </div>
</x-layout>