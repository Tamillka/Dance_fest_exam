<x-admin-layout>
    <x-slot name="title">
        {{ __('messages.edit_event') }}
    </x-slot>

    <div class="admin-form-card">
        <h2>{{ __('messages.edit_event') }}</h2>

        <form action="{{ route('events.update', $event)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="d-flex align-items-center gap-5">
                <div class="mb-3 w-100">
                    <label class="form-label">{{ __('messages.name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $event->name) }}">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3 w-100">
                    <label class="form-label">{{ __('messages.category') }}</label>
                    <select name="event_category_id" class="form-select">
                        <option value="">{{ __('messages.choose_category') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('event_category_id', $event->event_category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('event_category_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>
            <div class="d-flex align-items-center gap-5">
                <div class="mb-3 w-100">
                    <label class="form-label">{{ __('messages.location') }}</label>
                    <input type="text" name="location" class="form-control"
                        value="{{ old('location', $event->location) }}">
                    @error('location') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3 w-100">
                    <label class="form-label">{{ __('messages.event_date') }}</label>
                    <input type="datetime-local" name="event_date" class="form-control"
                        value="{{ old('event_date', $event->event_date) }}">
                    @error('event_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            @if($event->image_path)
                <div class="mb-3">
                    <label class="form-label">{{ __('messages.current') }}</label><br>

                    <img src="{{ asset('storage/' . $event->image_path) }}" alt="{{ $event->name }}"
                        style="max-width: 260px; border-radius: 12px;">
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">{{ __('messages.change_img') }}</label>

                <input type="file" name="image" class="form-control" accept="image/*">

                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('messages.desc') }} LV</label>
                <textarea name="description_lv" class="form-control"
                    rows="4">{{ old('description_lv', $event->description_lv) }}</textarea>
                @error('description_lv') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('messages.desc') }} EN</label>
                <textarea name="description_en" class="form-control"
                    rows="4">{{ old('description_en', $event->description_en) }}</textarea>
                @error('description_en') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-check mb-4">
                <input type="hidden" name="is_registration_open" value="0">
                <input class="form-check-input" type="checkbox" name="is_registration_open" value="1"
                    id="registrationOpen" @checked(old('is_registration_open', $event->is_registration_open))>

                <label class="form-check-label" for="registrationOpen">
                    {{ __('messages.registration_open') }}
                </label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-event">
                    {{ __('messages.save') }}
                </button>

                <a href="{{ route('admin.events.index') }}" class="btn btn-apply btn-outline-primary">
                    {{ __('messages.cancel') }}
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>