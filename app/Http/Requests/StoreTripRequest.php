<?php

namespace App\Http\Requests;

use App\Support\EnvLogger;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Driver;

class StoreTripRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check(); // Allow only authenticated users
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
            'is_started' => ['boolean'],
            'is_completed' => ['boolean'],
            'origin' => ['nullable', 'array'],
            'destination' => ['nullable', 'array'],
            'destination_name' => ['nullable', 'string', 'max:255'],
            'driver_location' => ['nullable', 'array'],
        ];
    }

    /**
     * Prepare the data for validation.
     * Normalize incoming JSON payloads that may use a `data` wrapper or camelCase keys.
     */
    protected function prepareForValidation(): void
    {
        $raw = null;
        try {
            $raw = $this->getContent();
            EnvLogger::debug('Raw request content captured for store trip', ['raw' => $raw]);
        } catch (\Throwable $e) {
            Log::error('EnvLogger::debug failed', ['place' => 'StoreTripRequest.prepareForValidation.raw', 'error' => $e->getMessage()]);
        }

        $payload = [];
        if (!empty($raw)) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && !empty($decoded)) {
                $payload = $decoded;
            }
        }

        // Fallback to json() and all()
        if (empty($payload)) {
            $payload = $this->json()->all() ?: $this->all();
        }

        // unwrap `data` wrapper
        if (isset($payload['data']) && is_array($payload['data'])) {
            $payload = $payload['data'];
        }

        // map common camelCase to snake_case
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

        // Ensure the authenticated user is the trip owner (always set user_id from Auth)
        if (Auth::check()) {
            $normalized['user_id'] = Auth::id();
            // If driver_id is missing, attempt to find a Driver record for the authenticated user
            if (empty($normalized['driver_id'])) {
                try {
                    $driver = Driver::where('user_id', Auth::id())->first();
                    if ($driver) {
                        $normalized['driver_id'] = $driver->id;
                    }
                } catch (\Throwable $e) {
                    Log::debug('Failed to lookup driver for authenticated user', ['error' => $e->getMessage()]);
                }
            }
        }

        if (!empty($normalized)) {
            $this->merge($normalized);
            try {
                EnvLogger::debug('Merged normalized input for StoreTripRequest', $normalized);
            } catch (\Throwable $e) {
                Log::error('EnvLogger::debug failed', ['place' => 'StoreTripRequest.prepareForValidation.merge', 'error' => $e->getMessage()]);
            }
        }
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        try {
            EnvLogger::debug('StoreTripRequest validated fields', $validated);
        } catch (\Throwable $e) {
            Log::error('EnvLogger::debug failed', ['place' => 'StoreTripRequest.validated', 'error' => $e->getMessage()]);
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
            'user_id.required' => 'A user is required for the trip.',
            'user_id.integer' => 'User ID must be an integer.',
            'user_id.exists' => 'The selected user does not exist.',
            'driver_id.required' => 'A driver is required for the trip.',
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
                'errors' => $validator->errors()->toArray(), // add this line to capture validation details
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }
}
