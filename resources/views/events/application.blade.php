<x-layout>
    <x-slot name="title">
        {{ __('messages.application') }} - {{ $event->name }}
    </x-slot>
    <a href="./" class="btn btn-second btn-outline-primary marg-t">
        <i class="fa-solid fa-arrow-left"></i> {{ __('messages.back') }}
    </a>
    <section class="apply-page">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="apply-event-card">

                    <img src="{{ asset('storage/' . $event->image_path) }}" alt="{{ $event->name }}"
                        class="apply-event-image">

                    <div class="apply-event-content">
                        <span class="event-category">{{ $event->category->name }}</span>
                        <h2>{{ $event->name }}</h2>

                        <p>
                            <i class="fa-solid fa-calendar-days me-2"></i>
                            {{ $event->event_date->format('d.m.Y H:i') }}
                        </p>

                        <p>
                            <i class="fa-solid fa-location-dot me-2"></i>
                            {{ $event->location }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="apply-form-card">
                    <h1>{{ __('messages.apply_command') }}</h1>
                    <p class="apply-subtitle">{{ __('messages.fill_info') }}</p>

                    <form method="POST" action="{{ route('applications.store', $event->id) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="team_name" class="form-label">{{ __('messages.team_name') }}</label>
                            <input type="text" name="team_name" id="team_name"
                                class="form-control @error('team_name') is-invalid @enderror"
                                value="{{ old('team_name') }}">

                            @error('team_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="participant_count" class="form-label">{{ __('messages.count') }}</label>
                            <input type="number" name="participant_count" id="participant_count" min="1"
                                class="form-control @error('participant_count') is-invalid @enderror"
                                value="{{ old('participant_count') }}">

                            @error('participant_count')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="comment" class="form-label">{{ __('messages.comment') }}</label>
                            <textarea name="comment" id="comment" rows="5"
                                class="form-control @error('comment') is-invalid @enderror"
                                placeholder="{{ __('messages.more_info') }}">{{ old('comment') }}</textarea>

                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-event">
                                {{ __('messages.send_application') }}
                            </button>

                            <a href="{{ route('events.show', $event->id) }}"
                                class="btn btn-second btn-outline-secondary">
                                {{ __('messages.back') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>