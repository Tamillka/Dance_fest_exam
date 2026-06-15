<x-admin-layout>
    <x-slot name="title">
        Rediģēt pieteikumu
    </x-slot>

    <div class="admin-form-card">
        <h2>Rediģēt pieteikumu #{{ $application->id }}</h2>

        <div class="mb-3">
            <strong>Pasākums:</strong>
            {{ $application->event->name }}
        </div>

        <div class="mb-3">
            <strong>Lietotājs:</strong>
            {{ $application->user->name }} — {{ $application->user->email }}
        </div>

        <div class="mb-3">
            <strong>Komanda:</strong>
            {{ $application->team_name }}
        </div>

        <div class="mb-3">
            <strong>Dalībnieku skaits:</strong>
            {{ $application->participant_count }}
        </div>

        <div class="mb-4">
            <strong>Komentārs:</strong>
            <p>{{ $application->comment ?? 'Nav komentāra.' }}</p>
        </div>

        <form action="{{ route('admin.applications.update', $application) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Statuss</label>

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
                    Saglabāt
                </button>

                <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary">
                    Atcelt
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>