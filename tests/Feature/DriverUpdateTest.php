<?php

use App\Models\Driver;
use App\Models\User;

beforeEach(function () {
    // create a user and driver for tests
    $this->user = User::factory()->create();
    $this->driver = Driver::factory()->create(['user_id' => $this->user->id]);
});

it('updates driver with snake_case json', function () {
    $token = $this->user->createToken('test')->plainTextToken;

    $payload = [
        'licence_number' => 'TEST123',
        'city' => 'Test City',
    ];

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
        'Accept' => 'application/json',
    ])->patchJson("/api/driver/{$this->driver->id}", $payload);

    $response->assertStatus(200);
    $response->assertJsonPath('data.licenceNumber', 'TEST123');
    $response->assertJsonPath('data.city', 'Test City');

    $this->assertDatabaseHas('drivers', ['id' => $this->driver->id, 'licence_number' => 'TEST123']);
});

it('updates driver with camelCase data wrapper', function () {
    $token = $this->user->createToken('test')->plainTextToken;

    $payload = [
        'data' => [
            'licenceNumber' => 'TEST456',
            'city' => 'Wrapped City',
        ],
    ];

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
        'Accept' => 'application/json',
    ])->patchJson("/api/driver/{$this->driver->id}", $payload);

    $response->assertStatus(200);
    $response->assertJsonPath('data.licenceNumber', 'TEST456');
    $response->assertJsonPath('data.city', 'Wrapped City');

    $this->assertDatabaseHas('drivers', ['id' => $this->driver->id, 'licence_number' => 'TEST456']);
});

it('soft-deletes and restores a driver by owner', function () {
    $token = $this->user->createToken('test')->plainTextToken;

    // Delete
    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
        'Accept' => 'application/json',
    ])->deleteJson("/api/driver/{$this->driver->id}");

    $response->assertStatus(204);

    $this->assertSoftDeleted('drivers', ['id' => $this->driver->id]);

    // Restore - route not present yet, implement via controller action if desired
    $restoreResponse = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
        'Accept' => 'application/json',
    ])->postJson("/api/driver/{$this->driver->id}/restore");

    $restoreResponse->assertStatus(200);
    $this->assertDatabaseHas('drivers', ['id' => $this->driver->id, 'deleted_at' => null]);
});
