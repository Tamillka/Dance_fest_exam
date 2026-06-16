<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4 d-flex justify-content-between">
    <div class="container">
        <img src="{{ asset('images/Dancelogo.png') }}" alt="Dance Fest Logo" class="logo">
        <div class="d-flex align-items-center gap-3">
            <a class="navbar-brand" href="{{ route('events.index') }}">{{ __('messages.events') }}</a>
            <a class="navbar-brand" href="./#aboutus">{{ __('messages.about') }}</a>
            <a class="navbar-brand" href="#kontakti">{{ __('messages.contacts') }}</a>
            @auth
                <a class="navbar-brand" href="{{ route('applications.index') }}">{{ __('messages.applications') }}</a>
            @endauth
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="d-flex align-items-center gap-1"><a href="{{ route('lang.switch', 'lv') }}"
                    class="lang-link {{ app()->getLocale() == 'lv' ? 'active-lang' : '' }}">
                    LV </a> |
                <a href="{{ route('lang.switch', 'en') }}"
                    class="lang-link {{ app()->getLocale() == 'en' ? 'active-lang' : '' }}">
                    EN</a>
            </div>
            @auth
                @if(auth()->user()->role->name === 'admin')
                    <a href="{{ route('admin.events.index') }}"><i class="settings fa-solid fa-screwdriver-wrench"></i></a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-second btn-outline-primary">{{ __('messages.logout') }}</button>
                </form>
            @endauth
            @guest
                <a class="btn btn-login btn-outline-primary" href="{{ route('login') }}">{{ __('messages.login') }}</a>
            @endguest
        </div>
    </div>
</nav>