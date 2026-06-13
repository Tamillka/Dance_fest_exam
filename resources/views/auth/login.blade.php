<x-layout>
    <x-slot name="title">
        Login
    </x-slot>
    <div class="auth-wrapper">
        <div class="auth-card">
            <img src="{{ asset('images/Dancelogo.png') }}" alt="Dance Fest" class="auth-logo">
            <h2>Laipni lūdzam!</h2>
            <p class="auth-subtitle">
                Pieslēdzieties savam Dance Fest kontam
            </p>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-envelope me-2"></i>
                        E-pasts
                    </label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">
                        <i class="fa-solid fa-lock me-2"></i>
                        Parole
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
                    Pieslēgties
                </button>
            </form>

            <div class="auth-footer">
                <em>Neesi dalībnieks?</em>
                <a href="{{ route('register') }}">
                    Reģistrēties
                </a>
            </div>
        </div>
    </div>
</x-layout>