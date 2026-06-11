<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Event;
use App\Models\ApplicationStatus;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Event $event)
    {
        return view('events.application', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Event $event)
    {
            $validated = $request->validate([
            'team_name' => 'required|string|max:255',
            'participant_count' => 'required|integer|min:1',
            'comment' => 'nullable|string|max:1000',
        ]);

        $status = ApplicationStatus::where('name', 'new')->first();
        try {
            Application::create([
                'user_id' => 1, // потом auth()->id()
                'event_id' => $event->id,
                'application_status_id' => $status->id,
                'team_name' => $validated['team_name'],
                'participant_count' => $validated['participant_count'],
                'comment' => $validated['comment'] ?? null,
            ]);

            return redirect()
                ->route('events.show', $event)
                ->with('success', 'Pieteikums veiksmīgi nosūtīts!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Neizdevās nosūtīt pieteikumu!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
