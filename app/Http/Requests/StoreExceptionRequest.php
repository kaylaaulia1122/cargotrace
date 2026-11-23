<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExceptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isStaff();
    }

    public function rules(): array
    {
        return [
            'tracking_event_id' => ['nullable', 'exists:tracking_events,id'],
            'exception_type' => ['required', 'in:CUSTOMS_HOLD,WEATHER_DELAY,PORT_CONGESTION,DAMAGED,MISROUTED,DOCUMENTATION_ISSUE'],
            'severity' => ['required', 'in:LOW,MEDIUM,HIGH,CRITICAL'],
            'description' => ['required', 'string', 'max:1000'],
            'impact_delay_hours' => ['nullable', 'numeric', 'min:0'],
            'detected_at' => ['nullable', 'date'],
        ];
    }
}
