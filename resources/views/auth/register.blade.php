<x-layout>
    <x-slot name="title">
        {{ __('messages.login_register.register') }}
    </x-slot>

    <div class="auth-wrapper">
        <div class="auth-card register-card ">
            <img src="{{ asset('images/Dancelogo.png') }}" alt="Dance Fest" class="auth-logo register-logo">
            <h2>{{ __('messages.login_register.create_account') }}</h2>
            <p class="auth-subtitle">
                {{ __('messages.login_register.become_part') }}
            </p>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-user me-2"></i>
                        {{ __('messages.login_register.username') }}
                    </label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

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

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-lock me-2"></i>
                        {{ __('messages.login_register.password') }}
                    </label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fa-solid fa-shield-halved me-2"></i>
                        {{ __('messages.login_register.confirm_password') }}
                    </label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-event w-100">
                    {{ __('messages.register') }}
                </button>
            </form>

            <div class="auth-footer">
                <em>{{ __('messages.login_register.already_registered') }}</em>
                <a href="{{ route('login') }}">
                    {{ __('messages.login_register.login_here') }}
                </a>
            </div>

        </div>
    </div>
</x-layout>