<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrackingEventRequest;
use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class TrackingEventController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected TrackingService $trackingService
    ) {}

    public function store(StoreTrackingEventRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('addTracking', $shipment);

        $this->trackingService->addEvent($shipment, $request->validated(), Auth::user());

        return back()->with('success', 'New tracking checkpoint recorded successfully.');
    }
}
