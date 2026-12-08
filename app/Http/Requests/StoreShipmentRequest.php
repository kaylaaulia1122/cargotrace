<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isStaff();
    }

    public function rules(): array
    {
        return [
            'reference_number' => ['nullable', 'string', 'max:50'],
            'customer_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'different:destination_location_id', 'exists:locations,id'],
            'destination_location_id' => ['required', 'different:origin_location_id', 'exists:locations,id'],
            'cargo_type' => ['required', 'string', 'max:100'],
            'total_weight_kg' => ['required', 'numeric', 'min:0.1'],
            'total_volume_cbm' => ['nullable', 'numeric', 'min:0.01'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['nullable', 'array'],
            'items.*.description' => ['required', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.weight_kg' => ['required', 'numeric', 'min:0.01'],
            'items.*.package_type' => ['nullable', 'string'],
            'items.*.hs_code' => ['nullable', 'string'],
            'items.*.value_amount' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
