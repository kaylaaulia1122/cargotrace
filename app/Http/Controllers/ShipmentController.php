<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\WeatherService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected WeatherService $weatherService,
        protected \App\Services\CurrencyService $currencyService
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Shipment::class);

        $filters = $request->only([
            'search',
            'status',
            'carrier_id',
            'is_delayed',
            'origin_id',
            'destination_id',
            'date_from',
            'date_to',
            'sort_by',
            'sort_order',
        ]);

        $shipments = $this->shipmentService->getShipmentsForUser(Auth::user(), $filters, 10);
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'locations', 'filters'));
    }

    public function create(): View
    {
        $this->authorize('create', Shipment::class);

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(StoreShipmentRequest $request): RedirectResponse
    {
        $this->authorize('create', Shipment::class);

        $shipment = $this->shipmentService->createShipment($request->validated(), Auth::user());

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Shipment #{$shipment->tracking_number} created successfully.");
    }

    public function show(Shipment $shipment): View
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'trackingEvents.creator',
            'exceptions.reporter',
            'exceptions.resolver',
        ]);

        // Get weather at current coordinates or origin
        $lat = $shipment->current_latitude ?? $shipment->origin?->latitude;
        $lng = $shipment->current_longitude ?? $shipment->origin?->longitude;
        $weather = $this->weatherService->getCurrentWeather($lat, $lng);

        // Get route coordinates for Leaflet Map
        $routePoints = $this->trackingService->getRouteCoordinates($shipment);

        $locations = Location::orderBy('name')->get();
        $currencyService = $this->currencyService;

        return view('shipments.show', compact('shipment', 'weather', 'routePoints', 'locations', 'currencyService'));
    }

    public function waybill(Shipment $shipment): View
    {
        $this->authorize('view', $shipment);

        $shipment->load([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'exceptions',
        ]);

        $currencyService = $this->currencyService;

        return view('shipments.waybill', compact('shipment', 'currencyService'));
    }

    public function simulatePing(Shipment $shipment): RedirectResponse
    {
        $this->authorize('addTracking', $shipment);

        $event = $this->trackingService->simulatePing($shipment, Auth::user());

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Radar Telemetry Ping logged successfully: Coordinates updated to ({$event->latitude}, {$event->longitude}).");
    }

    public function edit(Shipment $shipment): View
    {
        $this->authorize('update', $shipment);

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.edit', compact('shipment', 'carriers', 'locations'));
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('update', $shipment);

        $this->shipmentService->updateShipment($shipment, $request->validated());

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Shipment #{$shipment->tracking_number} updated successfully.");
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $this->authorize('delete', $shipment);

        $this->shipmentService->deleteShipment($shipment);

        return redirect()->route('shipments.index')
            ->with('success', "Shipment #{$shipment->tracking_number} deleted successfully.");
    }
}
