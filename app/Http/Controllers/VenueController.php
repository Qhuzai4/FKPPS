<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;
use App\Models\ScheduleSession;

class VenueController extends Controller
{
    /**
     * Display a listing of the venues.
     */
    public function index()
    {
        // Get all venues with their schedule sessions
        $venues = Venue::with('scheduleSessions')->get();
        return response()->json($venues);
    }

    public function viewIndex()
    {
        $venues = Venue::all();
        return view('venues.index', compact('venues'));
    }


    /**
     * Store a newly created venue in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'venueName' => 'required|string|max:255',
            'location'  => 'required|string|max:255',
            'capacity'  => 'required|integer|min:1',
        ]);

        // Create venue
        $venue = Venue::create($validated);

        return response()->json($venue, 201);
    }

    /**
     * Display the specified venue.
     */
    public function show($id)
    {
        $venue = Venue::with('scheduleSessions')->findOrFail($id);
        return response()->json($venue);
    }

    /**
     * Update the specified venue in storage.
     */
    public function update(Request $request, $id)
    {
        $venue = Venue::findOrFail($id);

        $validated = $request->validate([
            'venueName' => 'sometimes|string|max:255',
            'location'  => 'sometimes|string|max:255',
            'capacity'  => 'sometimes|integer|min:1',
        ]);

        $venue->update($validated);

        return response()->json($venue);
    }

    /**
     * Remove the specified venue from storage.
     */
    public function destroy($id)
    {
        $venue = Venue::findOrFail($id);
        $venue->delete();

        return response()->json(['message' => 'Venue deleted successfully'], 200);
    }

    public function updateScheduleVenue(Request $request, $scheduleId)
    {
        // Validate input
        $request->validate([
            'venue_id' => 'required|exists:venues,id',
        ]);

        // Find the schedule
        $schedule = ScheduleSession::findOrFail($scheduleId);

        // Update the venue
        $schedule->update([
            'venue_id' => $request->venue_id,
        ]);

        return redirect()->back()->with('success', 'Venue updated successfully!');
    }
}