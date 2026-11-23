<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isStaff();
    }

    public function rules(): array
    {
        return [
            'reference_number' => ['nullable', 'string', 'max:50'],
            'carrier_id' => ['sometimes', 'exists:carriers,id'],
            'status' => ['sometimes', 'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED'],
            'cargo_type' => ['sometimes', 'string', 'max:100'],
            'total_weight_kg' => ['sometimes', 'numeric', 'min:0.1'],
            'total_volume_cbm' => ['nullable', 'numeric', 'min:0.01'],
            'expected_departure' => ['sometimes', 'date'],
            'expected_arrival' => ['sometimes', 'date'],
            'estimated_arrival' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
