<x-layout>
    <x-slot name="title">
        {{ $event->name }}
    </x-slot>
    <a href="./" class="btn btn-second btn-outline-primary marg-t">
        <i class="fa-solid fa-arrow-left"></i> {{ __('messages.back') }}
    </a>
    <section class="event-show">
        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <img src="{{ asset('storage/' . $event->image_path) }}" alt="{{ $event->name }}"
                    class="event-show-image">
            </div>

            <div class="col-lg-6">
                <div class="event-show-info">
                    <p class="event-category">{{ $event->category->name }}</p>

                    <h1>{{ $event->name }}</h1>

                    <p class="event-detail">
                        <i class="fa-solid fa-calendar-days me-2"></i>
                        {{ $event->event_date->format('d.m.Y H:i') }}
                    </p>

                    <p class="event-detail">
                        <i class="fa-solid fa-location-dot me-2"></i>
                        {{ $event->location }}
                    </p>

                    <p class="event-detail">
                        <i class="fa-solid fa-door-open me-2"></i>
                        @if($event->is_registration_open)
                            {{ __('messages.registration_open') }}
                        @else
                            {{ __('messages.registration_closed') }}
                        @endif
                    </p>

                    @if($event->is_registration_open)
                        @auth
                            <a href="{{ route('applications.create', $event->id) }}" class="btn btn-event mt-3">
                                {{ __('messages.apply_command') }}
                            </a>
                        @endauth
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-event btn-outline-primary mt-3">
                                {{ __('messages.login_for_apply') }}
                            </a>
                        @endguest
                    @else
                        <button class="btn btn-secondary mt-3" disabled>
                            {{ __('messages.registration_closed') }}
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="event-description mt-3">
            <h2>{{ __('messages.about_event') }}</h2>
            <p>{{ $event->description }}</p>
        </div>
    </section>
</x-layout>