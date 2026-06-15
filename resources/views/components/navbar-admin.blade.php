<aside class="admin-sidebar">
    <div>
        <h1 class="admin-title">Administrēšana</h1>

        <div class="admin-user">
            <div class="admin-avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <p>{{ auth()->user()->name }}</p>
            <small>Administrators</small>
        </div>

        <nav class="admin-menu">
            <a href="{{ route('admin.events.index') }}">
                <i class="fa-solid fa-calendar-days"></i>
                {{ __('messages.events') }}
            </a>

            <a href="{{ route('admin.categories.index') }}">
                <i class="fa-solid fa-layer-group"></i>
                Kategorijas
            </a>

            <a href="{{ route('admin.applications.index') }}">
                <i class="fa-solid fa-clipboard-list"></i>
                Pieteikumi
            </a>
        </nav>
    </div>

    <div class="admin-bottom">
        <a href="{{ route('events.index') }}" class="admin-main-link">
            <i class="fa-solid fa-house"></i>
            Main site
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                {{ __('messages.logout') }}
            </button>
        </form>
    </div>
</aside>