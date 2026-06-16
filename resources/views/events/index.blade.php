<x-layout>
    <x-slot name="title">
        {{ __('messages.events') }}
    </x-slot>
    <x-about />
    <h1 class="mb-4">{{ __('messages.main_page_events') }}</h1>
    <x-filter :categories="$categories" />
    @if ($events->count())
        <div class="row">
            @foreach ($events as $event)
                <div class="col-md-6 col-lg-4 mb-3">
                    <x-event-card :event="$event" />
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">{{ __('messages.no_events') }}</div>
    @endif
</x-layout>