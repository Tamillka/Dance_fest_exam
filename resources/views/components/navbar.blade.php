<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 d-flex justify-content-between">
    <div class="container">
        <img src="{{ asset('images/Dancelogo.png') }}" alt="Dance Fest Logo" class="logo">
        <div class="d-flex align-items center gap-3">
            <a class="navbar-brand" href="{{ route('events.index') }}">Pasākumi</a>
            <a class="navbar-brand" href="#jaunumi">Jaunumi</a>
            <a class="navbar-brand" href="#kontakti">Kontakti</a>
            @auth
                <a class="navbar-brand" href="{{ route('applications.index') }}">Pieteikumi</a>
            @endauth
        </div>
        <div class="d-flex align-items-center gap-2">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-second btn-outline-primary"> Logout</button>
                </form>
            @endauth
            @guest
                <a class="btn btn-login btn-outline-primary" href="{{ route('login') }}">Login</a>
            @endguest
        </div>
    </div>
</nav>