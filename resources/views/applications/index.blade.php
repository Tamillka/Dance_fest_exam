<x-layout>
    <x-slot name="title">
        Mani pieteikumi
    </x-slot>
    <h1 class="page-title mb-4">Mani pieteikumi</h1>

    @if($applications->isEmpty())
        <div class="empty-applications">
            <i class="fa-solid fa-clipboard-list"></i>
            <h3>Jums vēl nav pieteikumu</h3>
            <p>Izvēlieties pasākumu un piesakiet savu komandu.</p>
            <a href="{{ route('events.index') }}" class="btn btn-event">
                Apskatīt pasākumus
            </a>
        </div>
    @else
        <div class="applications-list">
            @foreach($applications as $application)
                <div class="application-card">
                    <div>
                        <h4>{{ $application->event->name }}</h4>
                        <p>
                            <i class="fa-solid fa-calendar-days me-2"></i>
                            {{ $application->event->event_date->format('d.m.Y H:i') }}
                        </p>
                        <a href="{{ route('events.show', $application->event->id) }}" class="link">
                            Skatīt pasākumu ->
                        </a>
                    </div>
                    <div>
                        <p><i class="fa-solid fa-users me-2"></i><b> {{ $application->team_name }}</b></p>
                        <p><em>Dejotāju skaits: <b>{{ $application->participant_count }}</b></em></p>
                    </div>
                    <div class="application-status d-flex flex-column align-items-end justify-content-between">
                        <span class="status-badge status-{{ $application->status->name }}">
                            {{ ucfirst($application->status->name) }}
                        </span>
                        <p><em>Izveidots: {{ $application->created_at->format('d.m.Y H:i') }}</em></p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layout>