<x-layout>
    <x-slot name="title">
        {{ $event->name }}
    </x-slot>
    <x-success-message />
    <a href="./" class="btn btn-second btn-outline-primary">
        <i class="fa-solid fa-arrow-left"></i> Atpakaļ
    </a>
    <section class="event-show">
        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <img src="{{ $event->image_url }}" alt="{{ $event->name }}" class="event-show-image">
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
                            Reģistrācija ir atvērta
                        @else
                            Reģistrācija ir slēgta
                        @endif
                    </p>

                    @if($event->is_registration_open)
                        @auth
                            <a href="{{ route('applications.create', $event->id) }}" class="btn btn-event mt-3">
                                Piesaki dejotājus
                            </a>
                        @endauth
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-event btn-outline-primary mt-3">
                                Ielogoties, lai pieteiktos
                            </a>
                        @endguest
                    @else
                        <button class="btn btn-secondary mt-3" disabled>
                            Reģistrācija slēgta
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <div class="event-description mt-3">
            <h2>Par pasākumu</h2>
            <p>{{ $event->description }}</p>
        </div>
    </section>
</x-layout>