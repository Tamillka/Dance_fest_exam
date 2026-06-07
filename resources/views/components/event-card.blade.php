<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <h5 class="card-title">{{ $event->title }}</h5>
        <p class="card-text"><small class="text-muted">{{ $event->event_date->format('d M Y') }} |
                {{ $event->location }}</small></p>
        <a href="{{ route('events.show', $event->id) }}" class="btn btn-primary">Skatīt vairāk</a>
    </div>
</div>