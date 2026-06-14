<form method="GET" action="{{ route('events.index') }}" class="event-filter mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">{{ __('messages.category') }}</label>
            <select name="category" class="form-select">
                <option value="">{{ __('messages.all_categories') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('messages.date_from') }}</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('messages.date_to') }}</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">{{ __('messages.sort_events') }}</label>
            <select name="sort" class="form-select">
                <option value="newest" @selected(request('sort') == 'newest')>{{ __('messages.newest') }}</option>
                <option value="oldest" @selected(request('sort') == 'oldest')>{{ __('messages.oldest') }}</option>
                <option value="az" @selected(request('sort') == 'az')>A-Z</option>
                <option value="za" @selected(request('sort') == 'za')>Z-A</option>
                <option value="date_asc" @selected(request('sort') == 'date_asc')>{{ __('messages.date_from1') }}</option>
                <option value="date_desc" @selected(request('sort') == 'date_desc')>{{ __('messages.date_to1') }}</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-event w-100">{{ __('messages.sort') }}</button>
            <a href="{{ route('events.index') }}" class="btn btn-second btn-outline-secondary"><i
                    class="fa-solid fa-x"></i></a>
        </div>
    </div>
</form>