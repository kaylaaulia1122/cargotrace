<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $shipment->carrier->type === 'AIR' ? 'Air Waybill (AWB)' : ($shipment->carrier->type === 'SEA' ? 'Ocean Bill of Lading (B/L)' : 'Surat Jalan Kargo Darat') }} - {{ $shipment->tracking_number }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F5F0E8;
            color: #1C1917;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff;
                color: #000000;
                padding: 0;
            }
            .waybill-sheet {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 20px !important;
            }
        }
    </style>
</head>
<body class="py-8 px-4 sm:px-6">

    <!-- Top Action Bar (No Print) -->
    <div class="max-w-4xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-stone-700 bg-white border border-stone-300 hover:bg-stone-50 transition-colors shadow-sm">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Shipment
        </a>

        <div class="flex items-center gap-3">
            <span class="text-xs text-stone-500 font-mono">
                Currency: <b>{{ $currencyService->getActiveCurrency() }}</b>
            </span>
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-stone-900 hover:bg-black transition-colors shadow-md">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Print Official Document
            </button>
        </div>
    </div>

    <!-- Official Printable Waybill Sheet -->
    <div class="waybill-sheet max-w-4xl mx-auto bg-white rounded-2xl border border-stone-300 shadow-xl p-8 text-stone-900">

        <!-- Document Header -->
        <div class="border-b-2 border-stone-900 pb-5 mb-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-7 h-7 rounded-lg bg-stone-900 text-white flex items-center justify-center font-bold text-xs">
                        CT
                    </span>
                    <span class="text-xl font-extrabold tracking-tight">CargoTrace Global Logistics</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-stone-100 text-stone-700 border border-stone-300">
                        Official Form
                    </span>
                </div>
                <h1 class="text-2xl font-black uppercase tracking-tight text-stone-900 mt-2 font-mono">
                    @if ($shipment->carrier->type === 'AIR')
                        Air Cargo Waybill (e-AWB)
                    @elseif ($shipment->carrier->type === 'SEA')
                        Multimodal Ocean Bill of Lading (B/L)
                    @else
                        Surat Jalan Kargo Darat (Consignment Note)
                    @endif
                </h1>
                <p class="text-xs text-stone-500">Multimodal Global Freight Visibility &amp; Customs Manifest Declaration</p>
            </div>

            <!-- Barcode & Tracking Number -->
            <div class="text-right flex flex-col items-end">
                <div class="text-2xl font-mono font-black tracking-tight text-stone-900">{{ $shipment->tracking_number }}</div>
                <div class="text-xs text-stone-500 font-mono mt-0.5">Ref: {{ $shipment->reference_number ?? 'N/A' }}</div>
                <!-- Mock Barcode -->
                <div class="mt-2 h-8 w-48 bg-stone-900 flex items-center justify-center text-[10px] text-white font-mono tracking-widest uppercase">
                    ||| | |||| | ||| || ||| |
                </div>
                <span class="text-[9px] font-mono text-stone-400 mt-0.5">IATA / FIATA / ISO COMPLIANT</span>
            </div>
        </div>

        <!-- 3-Column Parties & Carrier Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border border-stone-300 rounded-xl p-4 text-xs mb-5 bg-stone-50/50">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block mb-1">1. Shipper / Consignor</span>
                <div class="font-bold text-stone-900">{{ $shipment->customer->company_name ?? $shipment->customer->name }}</div>
                <div class="text-stone-600">{{ $shipment->customer->name }}</div>
                <div class="text-stone-500 font-mono">{{ $shipment->customer->phone ?? 'Contact on file' }}</div>
                <div class="text-stone-400">{{ $shipment->customer->email }}</div>
            </div>

            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block mb-1">2. Consignee / Delivery Target</span>
                <div class="font-bold text-stone-900">{{ $shipment->destination->name }}</div>
                <div class="text-stone-600">{{ $shipment->destination->city }}, {{ $shipment->destination->country }}</div>
                <div class="text-stone-500 font-mono">Hub Code: {{ $shipment->destination->code }}</div>
                <div class="text-stone-400 font-mono">Timezone: {{ $shipment->destination->timezone }}</div>
            </div>

            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400 block mb-1">3. Issuing Carrier &amp; Flight/Voyage</span>
                <div class="font-bold text-stone-900 flex items-center gap-1.5">
                    <i data-lucide="{{ $shipment->carrier->type === 'AIR' ? 'plane' : ($shipment->carrier->type === 'SEA' ? 'ship' : 'truck') }}" class="w-3.5 h-3.5 text-stone-700"></i>
                    {{ $shipment->carrier->name }}
                </div>
                <div class="text-stone-600 font-mono">Code: {{ $shipment->carrier->code }} &bull; Mode: {{ $shipment->carrier->type }}</div>
                <div class="text-stone-500 font-mono">Origin: {{ $shipment->origin->code }} ({{ $shipment->origin->city }})</div>
                <div class="text-emerald-700 font-bold mt-1">Status: {{ $shipment->status }}</div>
            </div>
        </div>

        <!-- Corridor Routing Schedule Block -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 border border-stone-300 rounded-xl p-3 text-xs mb-5 font-mono">
            <div>
                <span class="text-[9px] uppercase font-bold text-stone-400 block">Scheduled Departure</span>
                <span class="font-bold text-stone-900">{{ $shipment->expected_departure->format('Y-m-d H:i') }}</span>
            </div>
            <div>
                <span class="text-[9px] uppercase font-bold text-stone-400 block">Actual / Recorded Dep.</span>
                <span class="font-bold text-stone-900">{{ $shipment->actual_departure ? $shipment->actual_departure->format('Y-m-d H:i') : '-- Pending' }}</span>
            </div>
            <div>
                <span class="text-[9px] uppercase font-bold text-stone-400 block">Target Expected Arrival</span>
                <span class="font-bold text-stone-900">{{ $shipment->expected_arrival->format('Y-m-d H:i') }}</span>
            </div>
            <div>
                <span class="text-[9px] uppercase font-bold text-stone-400 block">Dynamic ETA Forecast</span>
                <span class="font-bold {{ $shipment->is_delayed ? 'text-red-700' : 'text-emerald-700' }}">
                    {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d H:i') : $shipment->expected_arrival->format('Y-m-d H:i') }}
                    @if ($shipment->is_delayed)
                    (+{{ $shipment->delay_hours }}h)
                    @endif
                </span>
            </div>
        </div>

        <!-- Cargo Manifest Items Table with Multi-Currency Valuation -->
        <div class="border border-stone-300 rounded-xl overflow-hidden mb-5">
            <div class="bg-stone-100 p-2.5 font-bold text-xs uppercase tracking-wider text-stone-700 flex items-center justify-between border-b border-stone-300">
                <span>Cargo Specification &amp; Declared Customs Manifest</span>
                <span class="font-mono text-[11px] text-stone-600 font-bold">
                    Active Currency: {{ $currencyService->getActiveCurrency() }}
                </span>
            </div>

            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-stone-500 font-bold uppercase text-[10px]">
                        <th class="py-2 px-3">Item Description</th>
                        <th class="py-2 px-3">HS Code</th>
                        <th class="py-2 px-3 text-center">Package</th>
                        <th class="py-2 px-3 text-right">Quantity</th>
                        <th class="py-2 px-3 text-right">Weight (KG)</th>
                        <th class="py-2 px-3 text-right">Base USD ($)</th>
                        <th class="py-2 px-3 text-right text-stone-900">Declared ({{ $currencyService->getActiveCurrency() }})</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 font-medium">
                    @php
                        $totalBaseUsd = 0;
                        $totalWeight = 0;
                        $totalQty = 0;
                    @endphp
                    @forelse ($shipment->items as $item)
                    @php
                        $totalBaseUsd += (float) ($item->value_amount ?? 0);
                        $totalWeight += (float) ($item->weight_kg ?? 0);
                        $totalQty += (int) ($item->quantity ?? 1);
                    @endphp
                    <tr>
                        <td class="py-2.5 px-3 font-bold text-stone-900">{{ $item->description }}</td>
                        <td class="py-2.5 px-3 font-mono text-stone-500">{{ $item->hs_code ?? 'N/A' }}</td>
                        <td class="py-2.5 px-3 text-center font-mono">{{ $item->package_type }}</td>
                        <td class="py-2.5 px-3 text-right font-mono">{{ $item->quantity }}</td>
                        <td class="py-2.5 px-3 text-right font-mono">{{ number_format($item->weight_kg, 2) }}</td>
                        <td class="py-2.5 px-3 text-right font-mono text-stone-500">
                            {{ $item->value_amount ? '$' . number_format($item->value_amount, 2) : '--' }}
                        </td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold text-stone-900">
                            {{ $item->value_amount ? $currencyService->format((float)$item->value_amount) : '--' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-3 px-3 text-center text-stone-400">General Freight Manifest (Summary Weight: {{ number_format($shipment->total_weight_kg) }} kg)</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-stone-50 border-t-2 border-stone-300 font-mono font-bold text-xs text-stone-900">
                        <td colspan="3" class="py-2.5 px-3 uppercase text-stone-600">Total Consignment Summary:</td>
                        <td class="py-2.5 px-3 text-right">{{ $totalQty > 0 ? $totalQty : 1 }} units</td>
                        <td class="py-2.5 px-3 text-right">{{ number_format($totalWeight > 0 ? $totalWeight : $shipment->total_weight_kg, 2) }} kg</td>
                        <td class="py-2.5 px-3 text-right text-stone-500">${{ number_format($totalBaseUsd, 2) }}</td>
                        <td class="py-2.5 px-3 text-right text-terracotta-700 font-extrabold text-sm">
                            {{ $currencyService->format($totalBaseUsd) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Special Handling, Exceptions & Notes -->
        <div class="border border-stone-300 rounded-xl p-4 text-xs mb-6 space-y-2 bg-stone-50/30">
            <div class="font-bold uppercase tracking-wider text-[10px] text-stone-400">Special Handling Instructions &amp; Exceptions Status:</div>
            <p class="text-stone-700">
                {{ $shipment->notes ?? 'Standard commercial transport protocol. Handle with care. Moisture sensitive.' }}
            </p>
            @if ($shipment->exceptions->count() > 0)
            <div class="pt-2 border-t border-stone-200">
                <span class="font-bold text-red-700 uppercase text-[10px]">Flagged Exception Incidents:</span>
                @foreach ($shipment->exceptions as $ex)
                <div class="text-[11px] text-stone-600 mt-0.5">
                    &bull; <b class="text-red-700">{{ $ex->exception_type }}</b> ({{ $ex->severity }}): {{ $ex->description }} [Status: {{ $ex->status }}]
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Sign-Off & Official Stamp Block -->
        <div class="grid grid-cols-3 gap-6 pt-4 border-t-2 border-stone-300 text-center text-xs">
            <div>
                <div class="h-16 flex items-end justify-center font-mono text-[10px] text-stone-400 italic">
                    {{ $shipment->customer->name }}
                </div>
                <div class="border-t border-stone-400 pt-1 font-bold text-stone-800">Shipper Signature</div>
                <div class="text-[10px] text-stone-500">Authorized Agent</div>
            </div>

            <div>
                <div class="h-16 flex items-center justify-center">
                    <!-- Stamp Mockup -->
                    <div class="border-2 border-dashed border-emerald-700 text-emerald-800 rounded-lg px-3 py-1 font-mono font-black uppercase text-[10px] rotate-[-5deg]">
                        VERIFIED BY CARGOTRACE<br>{{ now()->format('d M Y') }}
                    </div>
                </div>
                <div class="border-t border-stone-400 pt-1 font-bold text-stone-800">Carrier Verification Stamp</div>
                <div class="text-[10px] text-stone-500">Security Cleared</div>
            </div>

            <div>
                <div class="h-16 flex items-end justify-center font-mono text-[10px] text-stone-400 italic">
                    {{ $shipment->isDelivered() ? 'Sign-Off Complete' : 'Awaiting Consignee' }}
                </div>
                <div class="border-t border-stone-400 pt-1 font-bold text-stone-800">Consignee Acceptance</div>
                <div class="text-[10px] text-stone-500">Good Condition Receipt</div>
            </div>
        </div>

        <div class="mt-6 pt-3 border-t border-stone-200 text-center text-[10px] text-stone-400 font-mono">
            Document generated electronically via CargoTrace Visibility Platform &bull; Authenticity ID: CT-AWB-{{ md5($shipment->tracking_number) }} &bull; Open-Meteo &amp; Leaflet OSM Verified
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
