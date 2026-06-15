<?php

namespace App\Http\Controllers;

use App\Models\EventCategory;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = EventCategory::orderBy('id')->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_lv' => 'required|string|max:255|unique:event_categories,name_lv',
            'name_en' => 'required|string|max:255|unique:event_categories,name_en',
        ]);

        EventCategory::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategorija veiksmīgi izveidota!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.categories.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = EventCategory::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = EventCategory::findOrFail($id);

        $validated = $request->validate([
            'name_lv' => 'required|string|max:255|unique:event_categories,name_lv,' . $category->id,
            'name_en' => 'required|string|max:255|unique:event_categories,name_en,' . $category->id,
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategorija veiksmīgi atjaunināta!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = EventCategory::findOrFail($id);

        if ($category->events()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Šo kategoriju nevar dzēst, jo tai ir piesaistīti pasākumi.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategorija veiksmīgi dzēsta!');
    }
}
