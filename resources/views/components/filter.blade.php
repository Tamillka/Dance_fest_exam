<form method="GET" action="{{ route('events.index') }}" class="event-filter mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Kategorija</label>
            <select name="category" class="form-select">
                <option value="">Visas kategorijas</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">No</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>

        <div class="col-md-2">
            <label class="form-label">Līdz</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>

        <div class="col-md-3">
            <label class="form-label">Sakārtot pasākumus</label>
            <select name="sort" class="form-select">
                <option value="newest" @selected(request('sort') == 'newest')>No jaunākā pievienotā</option>
                <option value="oldest" @selected(request('sort') == 'oldest')>No vecākā pievienotā</option>
                <option value="az" @selected(request('sort') == 'az')>A-Z</option>
                <option value="za" @selected(request('sort') == 'za')>Z-A</option>
                <option value="date_asc" @selected(request('sort') == 'date_asc')>Tuvākie pēc datuma</option>
                <option value="date_desc" @selected(request('sort') == 'date_desc')>Vēlākie pēc datuma</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-event w-100">Atlasīt</button>
            <a href="{{ route('events.index') }}" class="btn btn-second btn-outline-secondary"><i
                    class="fa-solid fa-x"></i></a>
        </div>
    </div>
</form>