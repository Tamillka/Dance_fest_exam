<x-admin-layout>
    <x-slot name="title">
        Pieteikumi
    </x-slot>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="page-title">{{ __('messages.app_for_events') }}</h1>
    </div>

    <div class="admin-table-card">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ __('messages.event') }}</th>
                    <th>{{ __('messages.user') }}</th>
                    <th>{{ __('messages.team') }}</th>
                    <th>{{ __('messages.participants') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.created_at') }}</th>
                    <th class="text-end">{{ __('messages.activities') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($applications as $application)
                    <tr>
                        <td>#{{ $application->id }}</td>

                        <td>
                            <strong>{{ $application->event->name }}</strong>
                            <div class="text-muted small">
                                {{ $application->event->category->name }}
                            </div>
                        </td>

                        <td>
                            {{ $application->user->name }}
                            <div class="text-muted small">
                                {{ $application->user->email }}
                            </div>
                        </td>

                        <td>{{ $application->team_name }}</td>

                        <td>{{ $application->participant_count }}</td>

                        <td>
                            <span class="status-badge-admin status-{{ $application->status->name }}">
                                {{ ucfirst($application->status->name) }}
                            </span>
                        </td>

                        <td>
                            {{ $application->created_at->format('d.m.Y H:i') }}
                        </td>

                        <td class="text-end">
                            <a href="{{ route('admin.applications.edit', $application) }}"
                                class="btn btn-sm btn-outline-purple">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            Nav pieteikumu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>