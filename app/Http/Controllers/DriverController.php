<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Http\Resources\DriverResource;
use App\Http\Resources\DriverCollection;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new DriverCollection(Driver::paginate(10));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDriverRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Driver $driver)
    {
        return new DriverResource($driver);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Driver $driver)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDriverRequest $request, Driver $driver)
    {
        $request->validate([
            'licence_number' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'vehicle_make' => 'required|string|max:100',
            'vehicle_model' => 'required|string|max:100',
            'vehicle_plate' => 'required|string|max:20',
        ]);

        if(!$request->validated()) {
            return response()->json(['message' => 'Invalid data.'], 422);
        }

        if(!$driver->user) {
            return response()->json(['message' => 'Driver does not have an associated user.'], 404);
        }

        $user = $request->user();
        $user->update($request->validated()['name'] ? ['name' => $request->validated()['name']] : []);
        $user->driver()->updateOrCreate(collect($request->validated())->only([
            'licence_number',
            'phone_number',
            'address',
            'city',
            'state',
            'vehicle_make',
            'vehicle_model',
            'vehicle_plate',
        ])->toArray());

        $user->load('driver');

        return new DriverResource($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Driver $driver)
    {
        //
    }
}
