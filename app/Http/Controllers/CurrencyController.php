<?php

namespace App\Http\Controllers;

use App\Services\CurrencyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    public function __construct(
        protected CurrencyService $currencyService
    ) {}

    public function switchCurrency(Request $request): RedirectResponse
    {
        $currency = strtoupper($request->input('currency', 'USD'));
        $this->currencyService->setActiveCurrency($currency);

        $currencies = $this->currencyService->getSupportedCurrencies();
        $name = $currencies[$currency]['name'] ?? $currency;

        return back()->with('success', "Currency switched to {$currency} ({$name})");
    }

    public function getCurrencies(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'active_currency' => $this->currencyService->getActiveCurrency(),
            'currencies' => $this->currencyService->getSupportedCurrencies(),
        ]);
    }
}
