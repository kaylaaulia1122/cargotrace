<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\StoreTrackingEventRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentApiController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Shipment::class);

        $filters = $request->only([
            'search', 'status', 'carrier_id', 'is_delayed',
            'origin_id', 'destination_id', 'date_from', 'date_to',
            'sort_by', 'sort_order',
        ]);
        $perPage = min((int) $request->input('per_page', 15), 100);

        $shipments = $this->shipmentService->getShipmentsForUser($request->user(), $filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $shipments->items(),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ], 200);
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $this->authorize('create', Shipment::class);

        $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment created successfully.',
            'data' => $shipment,
        ], 201);
    }

    public function show(Request $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::with([
            'customer',
            'carrier',
            'origin',
            'destination',
            'items',
            'trackingEvents.location',
            'exceptions',
        ])->find($id);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $this->authorize('view', $shipment);

        return response()->json([
            'success' => true,
            'data' => $shipment,
        ], 200);
    }

    public function update(UpdateShipmentRequest $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $this->authorize('update', $shipment);

        $updated = $this->shipmentService->updateShipment($shipment, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Shipment updated successfully.',
            'data' => $updated,
        ], 200);
    }

    public function destroy(int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $this->authorize('delete', $shipment);

        $this->shipmentService->deleteShipment($shipment);

        return response()->json([
            'success' => true,
            'message' => 'Shipment deleted successfully.',
        ], 200);
    }

    public function tracking(int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $this->authorize('view', $shipment);

        $events = $shipment->trackingEvents()->with('location')->orderBy('recorded_at', 'asc')->get();
        $route = $this->trackingService->getRouteCoordinates($shipment);

        return response()->json([
            'success' => true,
            'data' => [
                'shipment_id' => $shipment->id,
                'tracking_number' => $shipment->tracking_number,
                'status' => $shipment->status,
                'events' => $events,
                'route_coordinates' => $route,
            ],
        ], 200);
    }

    public function storeTracking(StoreTrackingEventRequest $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $this->authorize('addTracking', $shipment);

        $event = $this->trackingService->addEvent($shipment, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Tracking event appended successfully.',
            'data' => $event,
        ], 201);
    }

    public function exceptions(int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $this->authorize('view', $shipment);

        $exceptions = $shipment->exceptions()->with(['reporter', 'resolver'])->latest('detected_at')->get();

        return response()->json([
            'success' => true,
            'data' => $exceptions,
        ], 200);
    }

    public function storeException(StoreExceptionRequest $request, int|string $id): JsonResponse
    {
        $shipment = Shipment::find($id);

        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $this->authorize('manageExceptions', $shipment);

        $exception = $this->exceptionService->reportException($shipment, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Shipment exception reported successfully.',
            'data' => $exception,
        ], 201);
    }

    public function updateException(UpdateExceptionRequest $request, int|string $id): JsonResponse
    {
        $exception = ShipmentException::with('shipment')->find($id);

        if (!$exception) {
            return response()->json(['success' => false, 'message' => 'Exception not found.'], 404);
        }

        $this->authorize('manageExceptions', $exception->shipment);

        $updated = $this->exceptionService->updateException($exception, $request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Exception updated successfully.',
            'data' => $updated,
        ], 200);
    }
}
