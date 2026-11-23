<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExceptionRequest;
use App\Http\Requests\UpdateExceptionRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ShipmentExceptionController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    public function store(StoreExceptionRequest $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('manageExceptions', $shipment);

        $this->exceptionService->reportException($shipment, $request->validated(), Auth::user());

        return back()->with('warning', 'Shipment exception reported. Customer and operations notified.');
    }

    public function update(UpdateExceptionRequest $request, ShipmentException $exception): RedirectResponse
    {
        $this->authorize('manageExceptions', $exception->shipment);

        $this->exceptionService->updateException($exception, $request->validated(), Auth::user());

        return back()->with('success', 'Exception status updated successfully.');
    }
}
