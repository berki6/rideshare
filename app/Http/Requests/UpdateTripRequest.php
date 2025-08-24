<?php

namespace App\Http\Requests;

use App\Support\EnvLogger;
use App\Models\Driver;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UpdateTripRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // allow only authenticated users who own the trip
        $trip = $this->route('trip');
        if (! Auth::check()) {
            return false;
        }

        if ($trip && isset($trip->user_id)) {
            return Auth::id() === $trip->user_id;
        }

        // fallback to allowing authenticated users (e.g. admin flows can be added later)
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Use "sometimes" so partial updates are allowed.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'driver_id' => ['sometimes', 'integer', 'exists:drivers,id'],
            'is_started' => ['sometimes', 'boolean'],
            'is_completed' => ['sometimes', 'boolean'],
            'origin' => ['sometimes', 'nullable', 'array'],
            'destination' => ['sometimes', 'nullable', 'array'],
            'destination_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'driver_location' => ['sometimes', 'nullable', 'array'],
        ];
    }

    /**
     * Prepare the data for validation.
     * Normalize incoming JSON payloads that may use a `data` wrapper or camelCase keys.
     */
    protected function prepareForValidation(): void
    {
        // Capture raw content for debugging (non-fatal)
        $raw = null;
        try {
            $raw = $this->getContent();
            EnvLogger::debug('Raw request content captured for update trip', ['raw' => $raw]);
        } catch (\Throwable $e) {
            Log::debug('Failed to capture raw request content for UpdateTripRequest', ['error' => $e->getMessage()]);
        }

        $payload = [];
        if (! empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && ! empty($decoded)) {
                $payload = $decoded;
            }
        }

        // Fallback to json() and all()
        if (empty($payload)) {
            $payload = $this->json()->all() ?: $this->all();
        }

        // unwrap `data` wrapper if present
        if (isset($payload['data']) && is_array($payload['data'])) {
            $payload = $payload['data'];
        }

        // map common camelCase keys to snake_case expected by validation and models
        $map = [
            'userId' => 'user_id',
            'driverId' => 'driver_id',
            'isStarted' => 'is_started',
            'isCompleted' => 'is_completed',
            'destinationName' => 'destination_name',
            'driverLocation' => 'driver_location',
        ];

        $normalized = [];
        foreach ($payload as $key => $value) {
            $normalized[$map[$key] ?? $key] = $value;
        }

        // If user_id not provided, default to authenticated user (helps partial updates)
        if (Auth::check() && empty($normalized['user_id'])) {
            $normalized['user_id'] = Auth::id();
        }

        // If driver_id not provided, try to infer from authenticated user's Driver record
        if (Auth::check() && empty($normalized['driver_id'])) {
            try {
                $driver = Driver::where('user_id', Auth::id())->first();
                if ($driver) {
                    $normalized['driver_id'] = $driver->id;
                }
            } catch (\Throwable $e) {
                Log::debug('Failed to lookup driver for authenticated user in UpdateTripRequest', ['error' => $e->getMessage()]);
            }
        }

        if (! empty($normalized)) {
            $this->merge($normalized);
            try {
                EnvLogger::debug('Merged normalized input for UpdateTripRequest', $normalized);
            } catch (\Throwable $e) {
                Log::debug('EnvLogger::debug failed in UpdateTripRequest.prepareForValidation', ['error' => $e->getMessage()]);
            }
        }
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        try {
            EnvLogger::debug('UpdateTripRequest validated fields', $validated);
        } catch (\Throwable $e) {
            Log::debug('EnvLogger::debug failed in UpdateTripRequest.validated', ['error' => $e->getMessage()]);
        }

        return $validated;
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'user_id.integer' => 'User ID must be an integer.',
            'user_id.exists' => 'The selected user does not exist.',
            'driver_id.integer' => 'Driver ID must be an integer.',
            'driver_id.exists' => 'The selected driver does not exist.',
            'is_started.boolean' => 'The started status must be true or false.',
            'is_completed.boolean' => 'The completed status must be true or false.',
            'origin.array' => 'Origin must be an array.',
            'destination.array' => 'Destination must be an array.',
            'destination_name.string' => 'Destination name must be a string.',
            'destination_name.max' => 'Destination name may not be greater than 255 characters.',
            'driver_location.array' => 'Driver location must be an array.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        try {
            $response = response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $validator->errors(),
            ], 422);

            throw new HttpResponseException($response);
        } catch (\Throwable $e) {
            Log::error('failedValidation threw', [
                'errors' => method_exists($validator, 'errors') ? $validator->errors()->toArray() : null,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
