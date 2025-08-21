<?php

use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('creates driver with snake_case json', function () {
    $token = $this->user->createToken('test')->plainTextToken;

    $payload = [
        'licence_number' => 'STORE123',
        'address' => '123 Main St',
        'city' => 'Store City',
        'state' => 'Store State',
        'vehicle_make' => 'TestMake',
        'vehicle_model' => 'TestModel',
        'vehicle_plate' => 'ABC123',
        'status' => 'active',
    ];

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
        'Accept' => 'application/json',
    ])->postJson('/api/driver', $payload);

    $response->assertStatus(201);
    $response->assertJsonPath('data.licenceNumber', 'STORE123');
    $response->assertJsonPath('data.city', 'Store City');

    $this->assertDatabaseHas('drivers', ['licence_number' => 'STORE123']);
});

it('creates driver with camelCase data wrapper', function () {
    $token = $this->user->createToken('test')->plainTextToken;

    $payload = [
        'data' => [
            'licenceNumber' => 'STORE456',
            'address' => '456 Main St',
            'city' => 'Wrapped Store City',
            'state' => 'Wrapped State',
            'vehicleMake' => 'WrapMake',
            'vehicleModel' => 'WrapModel',
            'vehiclePlate' => 'XYZ789',
            'status' => 'inactive',
        ],
    ];

    $response = $this->withHeaders([
        'Authorization' => "Bearer {$token}",
        'Accept' => 'application/json',
    ])->postJson('/api/driver', $payload);

    $response->assertStatus(201);
    $response->assertJsonPath('data.licenceNumber', 'STORE456');
    $response->assertJsonPath('data.city', 'Wrapped Store City');

    $this->assertDatabaseHas('drivers', ['licence_number' => 'STORE456']);
});
