<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Http\Resources\DriverResource;
use App\Http\Resources\DriverCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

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
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDriverRequest $request)
    {
        $validated = $request->validated();

        // Create driver for the authenticated user. Filter out null values.
        $driver = Driver::create(array_filter([
            'user_id' => Auth::id(),
            'licence_number' => $validated['licence_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'vehicle_make' => $validated['vehicle_make'] ?? null,
            'vehicle_model' => $validated['vehicle_model'] ?? null,
            'vehicle_plate' => $validated['vehicle_plate'] ?? null,
            'status' => $validated['status'] ?? null,
        ]));

        // Reload relationships and return created resource
        $driver->refresh()->load('user');

        return (new DriverResource($driver))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $user->load('driver', 'driver.user');
        return new DriverResource($user->driver);
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Driver $driver)
    // {
    //     return new DriverResource($driver);
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDriverRequest $request, Driver $driver)
    {
        // Validation is handled by UpdateDriverRequest, no need to call $request->validate() here

        // Ensure the user relationship is loaded
        $driver->load('user');

        if (!$driver->user) {
            return response()->json(['message' => 'Driver does not have an associated user.'], 404);
        }

        $validated = $request->validated();

        // Update user name if present
        if (isset($validated['name'])) {
            $driver->user->update(['name' => $validated['name']]);
        }

        // Update driver details
        $driver->update(array_filter([
            'licence_number' => $validated['licence_number'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'vehicle_make' => $validated['vehicle_make'] ?? null,
            'vehicle_model' => $validated['vehicle_model'] ?? null,
            'vehicle_plate' => $validated['vehicle_plate'] ?? null,
            'status' => $validated['status'] ?? null,
        ]));

        // Reload the model and relationships to reflect updated data
        $driver->refresh()->load('user');

        // Return the updated Driver resource (previously returned the User)
        return new DriverResource($driver);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Driver $driver)
    {
        // Authorize the action using the DriverPolicy
        Gate::authorize('delete', $driver);

        try {
            $driver->delete();
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete driver.',
            ], 500);
        }

        // Successful deletion - return 204 No Content
        return response()->noContent();
    }

    /**
     * Restore a soft-deleted driver.
     */
    public function restore($id)
    {
        // Find the driver with trashed models included
        $driver = Driver::withTrashed()->findOrFail($id);

        // Use the sanctum guard to ensure token-based auth is respected in API calls/tests
        $user = auth('sanctum')->user();

        // Ensure requester is owner or admin
        if (!($user && ($user->id === $driver->user_id || ($user->is_admin ?? false)))) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (!$driver->trashed()) {
            return response()->json(['message' => 'Driver is not deleted.'], 400);
        }

        try {
            $driver->restore();
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Failed to restore driver.'], 500);
        }

        $driver->refresh()->load('user');

        return new DriverResource($driver);
    }
}
