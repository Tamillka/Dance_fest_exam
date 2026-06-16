<x-admin-layout>
    <x-slot name="title">
        Admin - {{ __('messages.categories') }}
    </x-slot>


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="page-title">{{ __('messages.event_categories') }}</h1>

        <a href="{{ route('admin.categories.create') }}" class="btn btn-event">
            <i class="fa-solid fa-plus me-2"></i>
            {{ __('messages.add_category') }}
        </a>
    </div>

    <div class="admin-table-card">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ __('messages.name') }}</th>
                    <th>{{ __('messages.created_at') }}</th>
                    <th class="text-end">{{ __('messages.activities') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>#{{ $category->id }}</td>
                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>
                        <td>{{ $category->created_at->format('d.m.Y H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                class="btn btn-sm btn-outline-purple">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                class="d-inline" onsubmit="return confirm('Vai tiešām vēlaties dzēst šo kategoriju?')">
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
</x-admin-layout>