<x-admin-layout>
    <x-slot name="title">
        {{ __('messages.edit_category') }}
    </x-slot>
    <div class="admin-form-card">
        <h2>{{ __('messages.edit_category') }}</h2>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">
                    {{ __('messages.name') }} (LV)
                </label>
                <input type="text" name="name_lv" class="form-control" value="{{ old('name_lv', $category->name_lv) }}">
            </div>

            <div class="mb-4">
                <label class="form-label">
                    {{ __('messages.name') }} (EN)
                </label>
                <input type="text" name="name_en" class="form-control" value="{{ old('name_en', $category->name_en) }}">
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-event">
                    {{ __('messages.save') }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-apply btn-outline-primary">
                    {{ __('messages.cancel') }}
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>