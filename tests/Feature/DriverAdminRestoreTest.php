<?php

use App\Models\Driver;
use App\Models\User;

it('allows admin to restore another users driver', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $driver = Driver::factory()->create(['user_id' => $owner->id]);

    $token = $admin->createToken('test')->plainTextToken;

    // soft delete by owner using token auth
    $ownerToken = $owner->createToken('test')->plainTextToken;
    $this->withHeaders([
        'Authorization' => "Bearer {$ownerToken}",
        'Accept' => 'application/json',
    ])->deleteJson("/api/driver/{$driver->id}");
    $this->assertSoftDeleted('drivers', ['id' => $driver->id]);

    // admin restores (use actingAs to ensure guard in tests)
    $response = $this->actingAs($admin, 'sanctum')->postJson("/api/driver/{$driver->id}/restore");

    $response->assertStatus(200);
    $this->assertDatabaseHas('drivers', ['id' => $driver->id, 'deleted_at' => null]);
});

it('prevents non-admin from restoring another users driver', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();

    $driver = Driver::factory()->create(['user_id' => $owner->id]);

    $token = $other->createToken('test')->plainTextToken;

    // soft delete by owner using token auth
    $ownerToken = $owner->createToken('test')->plainTextToken;
    $this->withHeaders([
        'Authorization' => "Bearer {$ownerToken}",
        'Accept' => 'application/json',
    ])->deleteJson("/api/driver/{$driver->id}");
    $this->assertSoftDeleted('drivers', ['id' => $driver->id]);

    // non-admin attempts restore (use actingAs)
    $response = $this->actingAs($other, 'sanctum')->postJson("/api/driver/{$driver->id}/restore");

    $response->assertStatus(403);
    $this->assertDatabaseHas('drivers', ['id' => $driver->id]);
});
