<x-layout>
    <x-slot name="title">
        Reģistrācija
    </x-slot>

    <div class="auth-wrapper">
        <div class="auth-card register-card ">
            <img src="{{ asset('images/Dancelogo.png') }}" alt="Dance Fest" class="auth-logo register-logo">
            <h2>Izveidot kontu</h2>
            <p class="auth-subtitle">
                Pievienojieties Dance Fest kopienai
            </p>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-user me-2"></i>
                        Lietotājvārds
                    </label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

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

                <div class="mb-3">
                    <label class="form-label">
                        <i class="fa-solid fa-lock me-2"></i>
                        Parole
                    </label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="fa-solid fa-shield-halved me-2"></i>
                        Apstiprināt paroli
                    </label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-event w-100">
                    Reģistrēties
                </button>
            </form>

            <div class="auth-footer">
                <em>Jau ir konts?</em>
                <a href="{{ route('login') }}">
                    Pieslēgties
                </a>
            </div>

        </div>
    </div>
</x-layout>