<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\TrackingService;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService,
        protected WeatherService $weatherService
    ) {}

    public function index(Request $request): View
    {
        $trackingNumber = trim($request->input('tracking_number', ''));
        $shipment = null;
        $weather = null;
        $routePoints = [];

        if ($trackingNumber !== '') {
            $shipment = Shipment::with([
                'carrier',
                'origin',
                'destination',
                'items',
                'trackingEvents.location',
                'openExceptions',
            ])->where('tracking_number', $trackingNumber)
              ->orWhere('reference_number', $trackingNumber)
              ->first();

            if ($shipment) {
                $lat = $shipment->current_latitude ?? $shipment->origin?->latitude;
                $lng = $shipment->current_longitude ?? $shipment->origin?->longitude;
                $weather = $this->weatherService->getCurrentWeather($lat, $lng);
                $routePoints = $this->trackingService->getRouteCoordinates($shipment);
            }
        }

        return view('tracking.public', compact('shipment', 'trackingNumber', 'weather', 'routePoints'));
    }
}
