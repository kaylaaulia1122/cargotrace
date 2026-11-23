<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Base query with access control scope
        $baseQuery = Shipment::forUser($user);

        // Core metric counters from DB
        $totalShipments = (clone $baseQuery)->count();
        $inTransitCount = (clone $baseQuery)->where('status', Shipment::STATUS_IN_TRANSIT)->count();
        $deliveredCount = (clone $baseQuery)->where('status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $baseQuery)->where('is_delayed', true)->count();

        // Exceptions count
        if ($user->isAdmin() || $user->isStaff()) {
            $openExceptionsCount = ShipmentException::whereIn('status', ['OPEN', 'INVESTIGATING'])->count();
        } else {
            $openExceptionsCount = ShipmentException::whereHas('shipment', function ($q) use ($user) {
                $q->where('customer_id', $user->id);
            })->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();
        }

        // On-time delivery rate
        $onTimeRate = 100.0;
        if ($totalShipments > 0) {
            $onTimeRate = round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1);
        }

        // Chart Data 1: Shipments by status
        $statusCounts = (clone $baseQuery)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statuses = [
            Shipment::STATUS_CREATED => $statusCounts[Shipment::STATUS_CREATED] ?? 0,
            Shipment::STATUS_BOOKED => $statusCounts[Shipment::STATUS_BOOKED] ?? 0,
            Shipment::STATUS_PICKED_UP => $statusCounts[Shipment::STATUS_PICKED_UP] ?? 0,
            Shipment::STATUS_IN_TRANSIT => $statusCounts[Shipment::STATUS_IN_TRANSIT] ?? 0,
            Shipment::STATUS_DELIVERED => $statusCounts[Shipment::STATUS_DELIVERED] ?? 0,
        ];

        // Chart Data 2: Shipments by Carrier
        $carrierCounts = (clone $baseQuery)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select('carriers.name as carrier_name', DB::raw('count(shipments.id) as count'))
            ->groupBy('carriers.name')
            ->pluck('count', 'carrier_name')
            ->toArray();

        // Chart Data 3: Exceptions by Type
        $exceptionQuery = ShipmentException::query();
        if ($user->isCustomer()) {
            $exceptionQuery->whereHas('shipment', fn($q) => $q->where('customer_id', $user->id));
        }
        $exceptionsByType = $exceptionQuery
            ->select('exception_type', DB::raw('count(*) as count'))
            ->groupBy('exception_type')
            ->pluck('count', 'exception_type')
            ->toArray();

        // Recent shipments
        $recentShipments = (clone $baseQuery)
            ->with(['carrier', 'origin', 'destination', 'customer'])
            ->latest('id')
            ->take(6)
            ->get();

        // Recent tracking updates
        $recentEventsQuery = TrackingEvent::with(['shipment', 'location'])->latest('recorded_at');
        if ($user->isCustomer()) {
            $recentEventsQuery->whereHas('shipment', fn($q) => $q->where('customer_id', $user->id));
        }
        $recentEvents = $recentEventsQuery->take(6)->get();

        // Multimodal Network Map Data: Bandara (AIR), Pelabuhan (SEA), and Cargo Darat (LAND)
        $multimodalLocations = Location::withCount(['originShipments', 'destinationShipments'])->get();

        $activeCorridors = (clone $baseQuery)
            ->with(['carrier', 'origin', 'destination'])
            ->whereIn('status', [Shipment::STATUS_BOOKED, Shipment::STATUS_PICKED_UP, Shipment::STATUS_IN_TRANSIT])
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'tracking_number' => $s->tracking_number,
                    'mode' => $s->carrier->type,
                    'carrier_name' => $s->carrier->name,
                    'cargo_type' => $s->cargo_type,
                    'status' => $s->status,
                    'is_delayed' => $s->is_delayed,
                    'delay_hours' => $s->delay_hours,
                    'delay_severity' => $s->delay_severity,
                    'origin' => [
                        'code' => $s->origin->code,
                        'name' => $s->origin->name,
                        'city' => $s->origin->city,
                        'type' => $s->origin->type,
                        'lat' => (float) $s->origin->latitude,
                        'lng' => (float) $s->origin->longitude,
                    ],
                    'destination' => [
                        'code' => $s->destination->code,
                        'name' => $s->destination->name,
                        'city' => $s->destination->city,
                        'type' => $s->destination->type,
                        'lat' => (float) $s->destination->latitude,
                        'lng' => (float) $s->destination->longitude,
                    ],
                    'current' => [
                        'name' => $s->current_location_name,
                        'lat' => $s->current_latitude ? (float) $s->current_latitude : (float) $s->origin->latitude,
                        'lng' => $s->current_longitude ? (float) $s->current_longitude : (float) $s->origin->longitude,
                    ],
                    'url' => route('shipments.show', $s->id),
                ];
            });

        return view('dashboard.index', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'onTimeRate',
            'statuses',
            'carrierCounts',
            'exceptionsByType',
            'recentShipments',
            'recentEvents',
            'multimodalLocations',
            'activeCorridors'
        ));
    }
}
