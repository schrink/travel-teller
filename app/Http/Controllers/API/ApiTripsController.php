<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Jobs\ExecuteMapApiCallJob;
use App\Nova\Trip;
use Illuminate\Http\Request;

class ApiTripsController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();

        // Check if narration style is provided in the request, or get user's preference, or default to style 1
        $narrationStyleId = $request->input('narration_style_id', $user->narration_style_preference ?? 1);

        // Check if type is provided in the request, or set it to 'one-way'
        $type = $request->input('type', 'one-way');

        // Create a new trip for this user
        $requestData = $request->all();
        $requestData['narration_style_id'] = $narrationStyleId;
        $trip = $user->trips()->create($requestData);

        // Call the map API to get the route waypoints for this trip
        $apiMethod = 'getRoute';
        $params = ['origin' => $request->origin, 'destination' => $request->destination, 'params' => []];
        $contextData = ['tripId' => $trip->id, 'userId' => $user->id];
        $methodHandler = 'getRouteForTrip'; // If you want to use a specific method handler
        dispatch(new ExecuteMapApiCallJob($apiMethod, $params, $contextData ?? null, $provider ?? null, $methodHandler ?? null));

        return response()->json($trip, 201);
    }
}
