<x-admin-layout>
    <x-slot name="title">
        Admin - {{ __('messages.events') }}
    </x-slot>


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="page-title">{{ __('messages.events') }}</h1>

        <a href="{{ route('events.create') }}" class="btn btn-event">
            <i class="fa-solid fa-plus me-2"></i>
            {{ __('messages.add_event') }}
        </a>
    </div>

    <div class="admin-table-card">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ __('messages.name') }}</th>
                    <th>{{ __('messages.location') }}</th>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.desc') }}</th>
                    <th class="text-end">{{ __('messages.activities') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach($events as $event)
                    <tr>
                        <td>#{{ $event->id }}</td>
                        <td>
                            <strong>{{ $event->name }}</strong>
                            <div class="text-muted small">
                                {{ $event->category->name }}
                            </div>
                        </td>
                        <td>{{ $event->location }}</td>
                        <td>{{ $event->event_date->format('d.m.Y H:i') }}</td>
                        <td>
                            {{ Str::limit($event->description, 60, '...') }}
                        </td>
                        <td class="text-end">
                            <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-outline-purple">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Vai tiešām vēlaties dzēst šo pasākumu?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <a href="{{ route('admin.events.deleted') }}" class="btn btn-event mt-3">{{ __('messages.deleted_events') }}</a>
</x-admin-layout>