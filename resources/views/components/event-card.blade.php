<div class="card event-card h-100">

    <img src="{{ asset('storage/' . $event->image_path) }}" alt="{{ $event->name }}" class=" card-img-top event-image">

    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $event->name }}</h5>

        <p class="event-info">
            <i class="fa-solid fa-calendar-days"></i> {{ $event->event_date->format('d.m.Y') }} | <i
                class="fa-solid fa-map-pin"></i> {{ $event->location }}
        </p>
        <div class="event-buttons d-flex justify-content-between gap-2 align-items-center">
            @auth
                <a href="{{ route('applications.create', $event->id) }}" class="btn btn-event mt-auto">
                    {{ __('messages.apply') }}</a>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="btn btn-event btn-outline-primary">
                    {{ __('messages.login_for_apply') }}
                </a>
            @endguest
            <a href="{{ route('events.show', $event->id) }}" class="btn btn-apply btn-outline-primary">
                {{ __('messages.view_more') }} <i class="fa-solid fa-plus"></i>
            </a>
        </div>
    </div>
</div>