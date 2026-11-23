<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::withCount(['originShipments', 'destinationShipments']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%")
                  ->orWhere('city', 'like', "%{$s}%")
                  ->orWhere('country', 'like', "%{$s}%");
            });
        }

        $locations = $query->orderBy('type')->orderBy('name')->paginate(12)->withQueryString();
        $allLocations = Location::all();

        return view('locations.index', compact('locations', 'allLocations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:locations,code'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:AIR,SEA,LAND'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'timezone' => ['nullable', 'string', 'max:50'],
        ]);

        $validated['timezone'] = $validated['timezone'] ?? 'Asia/Jakarta';

        $location = Location::create($validated);
        AuditLog::record('LOCATION_CREATED', $location, null, $location->toArray());

        return redirect()->route('locations.index')
            ->with('success', "Location '{$location->name}' ({$location->code}) added successfully.");
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:locations,code,' . $location->id],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:AIR,SEA,LAND'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'timezone' => ['nullable', 'string', 'max:50'],
        ]);

        $old = $location->toArray();
        $location->update($validated);
        AuditLog::record('LOCATION_UPDATED', $location, $old, $location->toArray());

        return redirect()->route('locations.index')
            ->with('success', "Location '{$location->name}' updated successfully.");
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->originShipments()->exists() || $location->destinationShipments()->exists()) {
            return redirect()->route('locations.index')
                ->with('error', "Cannot delete location '{$location->name}' because active shipments are linked to it.");
        }

        $old = $location->toArray();
        $location->delete();
        AuditLog::record('LOCATION_DELETED', $location, $old, null);

        return redirect()->route('locations.index')
            ->with('success', "Location '{$location->name}' deleted successfully.");
    }
}
