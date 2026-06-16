<x-admin-layout>
    <x-slot name="title">
        Admin - {{ __('messages.events') }}
    </x-slot>


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="page-title">{{ __('messages.deleted_events') }}</h1>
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
                            <form action="{{ route('admin.events.restore', $event->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button class="btn btn-sm btn-event">
                                    {{ __('messages.restore') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-layout>