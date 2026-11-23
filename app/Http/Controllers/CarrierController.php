<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Carrier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function index(Request $request): View
    {
        $query = Carrier::withCount('shipments');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('code', 'like', "%{$s}%")
                  ->orWhere('contact_email', 'like', "%{$s}%");
            });
        }

        $carriers = $query->orderBy('type')->orderBy('name')->paginate(12)->withQueryString();

        return view('carriers.index', compact('carriers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:AIR,SEA,LAND'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $carrier = Carrier::create($validated);
        AuditLog::record('CARRIER_CREATED', $carrier, null, $carrier->toArray());

        return redirect()->route('carriers.index')
            ->with('success', "Carrier '{$carrier->name}' added successfully.");
    }

    public function update(Request $request, Carrier $carrier): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code,' . $carrier->id],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:AIR,SEA,LAND'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->has('is_active');

        $old = $carrier->toArray();
        $carrier->update($validated);
        AuditLog::record('CARRIER_UPDATED', $carrier, $old, $carrier->toArray());

        return redirect()->route('carriers.index')
            ->with('success', "Carrier '{$carrier->name}' updated successfully.");
    }

    public function destroy(Carrier $carrier): RedirectResponse
    {
        if ($carrier->shipments()->exists()) {
            return redirect()->route('carriers.index')
                ->with('error', "Cannot delete carrier '{$carrier->name}' because active shipments are associated with it.");
        }

        $old = $carrier->toArray();
        $carrier->delete();
        AuditLog::record('CARRIER_DELETED', $carrier, $old, null);

        return redirect()->route('carriers.index')
            ->with('success', "Carrier '{$carrier->name}' deleted successfully.");
    }
}
