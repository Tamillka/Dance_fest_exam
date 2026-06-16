<x-admin-layout>
    <x-slot name="title">
        {{ __('messages.add_event') }}
    </x-slot>

    <div class="admin-form-card">
        <h2>{{ __('messages.add_event') }}</h2>

        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="d-flex align-items-center gap-5">
                <div class="mb-3 w-100">
                    <label class="form-label">{{ __('messages.name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3 w-100">
                    <label class="form-label">{{ __('messages.category') }}</label>
                    <select name="event_category_id" class="form-select">
                        <option value="">{{ __('messages.choose_category') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('event_category_id') == $category->id)>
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
                    <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                    @error('location') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3 w-100">
                    <label class="form-label">{{ __('messages.event_date') }}</label>
                    <input type="datetime-local" name="event_date" class="form-control" value="{{ old('event_date') }}">
                    @error('event_date') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('messages.image') }}</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('messages.desc') }} LV</label>
                <textarea name="description_lv" class="form-control" rows="4">{{ old('description_lv') }}</textarea>
                @error('description_lv') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('messages.desc') }} EN</label>
                <textarea name="description_en" class="form-control" rows="4">{{ old('description_en') }}</textarea>
                @error('description_en') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-check mb-4">
                <input type="hidden" name="is_registration_open" value="0">
                <input class="form-check-input" type="checkbox" name="is_registration_open" value="1"
                    id="registrationOpen" checked>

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