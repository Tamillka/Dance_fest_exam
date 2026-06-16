<footer class="site-footer" id="kontakti">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="{{ asset('images/Dancelogo.png') }}" alt="Dance Fest">
                <p>{{ __('messages.footer_desc') }}</p>
            </div>
            <div class="footer-links">
                <h5>{{ __('messages.links') }}</h5>

                <a href="{{ route('events.index') }}">
                    {{ __('messages.events') }}
                </a>

                <a href="#aboutus">
                    {{ __('messages.about') }}
                </a>

                <a href="#kontakti">
                    {{ __('messages.contacts') }}
                </a>
            </div>

            <div class="footer-links">
                <h5> {{ __('messages.dalibniekiem') }}</h5>

                @auth
                    <a href="{{ route('applications.index') }}">
                        {{ __('messages.my_app') }}
                    </a>
                @else
                    <a href="{{ route('login') }}">
                        {{ __('messages.login') }}
                    </a>

                    <a href="{{ route('register') }}">
                        {{ __('messages.register') }}
                    </a>
                @endauth
            </div>

            <div class="footer-links" id="contacts">
                <h5>{{ __('messages.contacts') }}</h5>
                <p>
                    <i class="fa-solid fa-envelope"></i>
                    info@dancefest.lv
                </p>
                <p>
                    <i class="fa-solid fa-phone"></i>
                    +371 20000000
                </p>
                <div class="footer-socials">
                    <a href="#">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} DanceFest. All rights reserved.
        </div>

    </div>
</footer>