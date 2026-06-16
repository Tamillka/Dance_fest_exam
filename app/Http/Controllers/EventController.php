<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function __construct(){
        $this->middleware('auth')->except(['index', 'show']);
    }
    /**
     * Display a listing of the resource.
     */
    public function adminIndex(Request $request){
        $query = Event::with('category');
        return view('admin.events.index', [
            'events' => $query->get(),
            'categories' => EventCategory::all(),
        ]);
    }
    public function index(Request $request){
        $query = Event::with('category');

        if ($request->filled('category')) {
            $query->where('event_category_id', $request->category);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('event_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('event_date', '<=', $request->date_to);
        }

        match ($request->sort) {
            'newest' => $query->orderBy('created_at', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            'az' => $query->orderBy('name', 'asc'),
            'za' => $query->orderBy('name', 'desc'),
            'date_asc' => $query->orderBy('event_date', 'asc'),
            'date_desc' => $query->orderBy('event_date', 'desc'),
            default => $query->orderBy('created_at', 'desc'),
        };

        return view('events.index', [
            'events' => $query->get(),
            'categories' => EventCategory::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (request()->user()->cannot('create', Event::class)) {
            abort(403, 'Jums nav pieejas šai darbībai!');
        }
        $categories = EventCategory::all();
        return view('admin.events.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description_lv' => 'required|string',
            'description_en' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'event_date' => 'required|date|after_or_equal:today',
            'is_registration_open' => 'required|boolean',
            'event_category_id' => 'required|exists:event_categories,id',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('events', 'public');
        }

        unset($validated['image']);

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('success', 'Pasākums veiksmīgi izveidots!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $event = Event::findOrFail($id);
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $event = Event::findOrFail($id);
        if (request()->user()->cannot('update', $event)) {
            abort(403, 'Jums nav pieejas šai darbībai!');
        }
        $categories = EventCategory::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event = Event::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description_lv' => 'required|string',
            'description_en' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'event_date' => 'required|date|after_or_equal:today',
            'is_registration_open' => 'required|boolean',
            'event_category_id' => 'required|exists:event_categories,id',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('events', 'public');
        }

        unset($validated['image']);

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Pasākums veiksmīgi atjaunināts!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        if (request()->user()->cannot('delete', $event)) {
            abort(403, 'Jums nav pieejas šai darbībai!');
        }
        $event->delete();
        return redirect()->route('admin.events.index')
            ->with('success', 'Pasākums veiksmīgi dzēsts!');
    }

    public function deleted()
    {
        $events = Event::onlyTrashed()
            ->with('category')
            ->latest('deleted_at')
            ->get();

        return view('admin.events.deleted', compact('events'));
    }   

    public function restore(string $id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);
        $event->restore();
        return redirect()
            ->route('admin.events.deleted')
            ->with('success', 'Pasākums veiksmīgi atjaunots!');
    }
}
