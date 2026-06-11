<x-layout>
    <x-slot name="title">
        Pasākumi
    </x-slot>
    <h1 class="mb-4">Tuvākie deju pasākumi</h1>
    <x-filter :categories="$categories" />
    @if ($events->count())
        <div class="row">

            @foreach ($events as $event)
                <div class="col-md-6 col-lg-4">
                    <x-event-card :event="$event" />
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">No events available.</div>
    @endif
</x-layout>