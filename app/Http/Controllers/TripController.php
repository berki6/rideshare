<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTripRequest;
use App\Http\Requests\UpdateTripRequest;
use App\Http\Resources\TripCollection;
use App\Http\Resources\TripResource;
use App\Models\Trip;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // eager-load driver.user (nested) and user to populate DriverResource->user and UserResource
        return new TripCollection(Trip::with(['driver.user', 'user'])->paginate(10));
    }

    // /**
    //  * Show the form for creating a new resource.
    //  */
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTripRequest $request)
    {
        $trip = Trip::create($request->validated());

        // ensure relations are loaded for the returned resource
        $trip->loadMissing(['driver.user', 'user']);

        return new TripResource($trip);
    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip)
    {
        // route-model-bound $trip — load the relations before passing to the Resource
        $trip->loadMissing(['driver.user', 'user']);

        return new TripResource($trip);
    }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(Trip $trip)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip)
    {
        //
    }
}
