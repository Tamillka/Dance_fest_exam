<x-admin-layout>
    <x-slot name="title">
        {{ __('messages.edit_app') }}
    </x-slot>

    <div class="admin-form-card">
        <h2>{{ __('messages.edit_app') }} #{{ $application->id }}</h2>

        <div class="mb-3">
            <strong>{{ __('messages.event') }}:</strong>
            {{ $application->event->name }}
        </div>

        <div class="mb-3">
            <strong>{{ __('messages.user') }}:</strong>
            {{ $application->user->name }} — {{ $application->user->email }}
        </div>

        <div class="mb-3">
            <strong>{{ __('messages.team') }}:</strong>
            {{ $application->team_name }}
        </div>

        <div class="mb-3">
            <strong>{{ __('messages.count') }}:</strong>
            {{ $application->participant_count }}
        </div>

        <div class="mb-4">
            <strong>{{ __('messages.comment') }}:</strong>
            <p>{{ $application->comment ?? 'Nav komentāra.' }}</p>
        </div>

        <form action="{{ route('admin.applications.update', $application) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">{{ __('messages.status') }}</label>

                <select name="application_status_id" class="form-select">
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" @selected(old('application_status_id', $application->application_status_id) == $status->id)>
                            {{ ucfirst($status->name) }}
                        </option>
                    @endforeach
                </select>

                @error('application_status_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-event">
                    {{ __('messages.save') }}
                </button>

                <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary">
                    {{ __('messages.cancel') }}
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>