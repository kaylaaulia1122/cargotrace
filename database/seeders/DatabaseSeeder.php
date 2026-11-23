<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (3 Distinct Roles: admin, staff, customer)
        $admin = User::firstOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'Alexander Vance',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+62 811-9988-7711',
                'company_name' => 'CargoTrace Global HQ',
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'staff@cargotrace.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62 812-3344-5566',
                'company_name' => 'CargoTrace Operations Hub',
            ]
        );

        $customer1 = User::firstOrCreate(
            ['email' => 'customer@cargotrace.com'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+62 813-7788-9900',
                'company_name' => 'PT Nusantara Jaya Mandiri',
            ]
        );

        $customer2 = User::firstOrCreate(
            ['email' => 'customer2@cargotrace.com'],
            [
                'name' => 'David Tan',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+65 9123-4567',
                'company_name' => 'Global Tech Solutions Pte Ltd',
            ]
        );

        $customer3 = User::firstOrCreate(
            ['email' => 'customer3@cargotrace.com'],
            [
                'name' => 'I Made Wijaya',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+62 819-5544-3322',
                'company_name' => 'PT Bali Boga Eksport',
            ]
        );

        // 2. Seed Multimodal Locations: Bandara (AIR), Pelabuhan (SEA), and Cargo Darat (LAND)
        
        // --- BANDARA (AIR) ---
        $cgk = Location::firstOrCreate(
            ['code' => 'CGK'],
            [
                'name' => 'Bandara Internasional Soekarno-Hatta',
                'city' => 'Tangerang / Jakarta',
                'country' => 'Indonesia',
                'type' => 'AIR',
                'latitude' => -6.1275000,
                'longitude' => 106.6537000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $kno = Location::firstOrCreate(
            ['code' => 'KNO'],
            [
                'name' => 'Bandara Internasional Kualanamu',
                'city' => 'Deli Serdang / Medan',
                'country' => 'Indonesia',
                'type' => 'AIR',
                'latitude' => 3.6422000,
                'longitude' => 98.8853000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $sin = Location::firstOrCreate(
            ['code' => 'SIN'],
            [
                'name' => 'Singapore Changi Airport',
                'city' => 'Changi',
                'country' => 'Singapore',
                'type' => 'AIR',
                'latitude' => 1.3644000,
                'longitude' => 103.9915000,
                'timezone' => 'Asia/Singapore',
            ]
        );

        $subAir = Location::firstOrCreate(
            ['code' => 'SUB'],
            [
                'name' => 'Bandara Internasional Juanda',
                'city' => 'Sidoarjo / Surabaya',
                'country' => 'Indonesia',
                'type' => 'AIR',
                'latitude' => -7.3798000,
                'longitude' => 112.7876000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $dps = Location::firstOrCreate(
            ['code' => 'DPS'],
            [
                'name' => 'Bandara Internasional I Gusti Ngurah Rai',
                'city' => 'Badung / Denpasar',
                'country' => 'Indonesia',
                'type' => 'AIR',
                'latitude' => -8.7481000,
                'longitude' => 115.1672000,
                'timezone' => 'Asia/Makassar',
            ]
        );

        // --- PELABUHAN (SEA) ---
        $priok = Location::firstOrCreate(
            ['code' => 'IDTPP'],
            [
                'name' => 'Pelabuhan Tanjung Priok',
                'city' => 'Jakarta Utara',
                'country' => 'Indonesia',
                'type' => 'SEA',
                'latitude' => -6.1039000,
                'longitude' => 106.8824000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $belawan = Location::firstOrCreate(
            ['code' => 'IDBLW'],
            [
                'name' => 'Pelabuhan Belawan',
                'city' => 'Medan',
                'country' => 'Indonesia',
                'type' => 'SEA',
                'latitude' => 3.7876000,
                'longitude' => 98.6914000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $sgsin = Location::firstOrCreate(
            ['code' => 'SGSIN'],
            [
                'name' => 'Port of Singapore (PSA Maritime)',
                'city' => 'Singapore',
                'country' => 'Singapore',
                'type' => 'SEA',
                'latitude' => 1.2644000,
                'longitude' => 103.8222000,
                'timezone' => 'Asia/Singapore',
            ]
        );

        $perak = Location::firstOrCreate(
            ['code' => 'IDTPR'],
            [
                'name' => 'Pelabuhan Tanjung Perak',
                'city' => 'Surabaya',
                'country' => 'Indonesia',
                'type' => 'SEA',
                'latitude' => -7.2023000,
                'longitude' => 112.7335000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $makassar = Location::firstOrCreate(
            ['code' => 'IDMAK'],
            [
                'name' => 'Pelabuhan Soekarno-Hatta Makassar',
                'city' => 'Makassar',
                'country' => 'Indonesia',
                'type' => 'SEA',
                'latitude' => -5.1226000,
                'longitude' => 119.4105000,
                'timezone' => 'Asia/Makassar',
            ]
        );

        // --- CARGO DARAT (LAND) ---
        $cikarang = Location::firstOrCreate(
            ['code' => 'CDP-HUB'],
            [
                'name' => 'Cikarang Dry Port Logistics Hub',
                'city' => 'Bekasi / Cikarang',
                'country' => 'Indonesia',
                'type' => 'LAND',
                'latitude' => -6.2847000,
                'longitude' => 107.1683000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $jktHub = Location::firstOrCreate(
            ['code' => 'JKT-HUB'],
            [
                'name' => 'Jakarta Intermodal Cargo Distribution Centre',
                'city' => 'Cakung / Jakarta Timur',
                'country' => 'Indonesia',
                'type' => 'LAND',
                'latitude' => -6.1856000,
                'longitude' => 106.9247000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $kim = Location::firstOrCreate(
            ['code' => 'KIM-MEDAN'],
            [
                'name' => 'KIM Medan Integrated Overland Logistics Hub',
                'city' => 'Medan',
                'country' => 'Indonesia',
                'type' => 'LAND',
                'latitude' => 3.6844000,
                'longitude' => 98.6722000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $subLand = Location::firstOrCreate(
            ['code' => 'SUB-LAND'],
            [
                'name' => 'Surabaya Intermodal Inland Cargo Terminal',
                'city' => 'Gresik / Surabaya',
                'country' => 'Indonesia',
                'type' => 'LAND',
                'latitude' => -7.2711000,
                'longitude' => 112.6840000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        $smgHub = Location::firstOrCreate(
            ['code' => 'SMG-HUB'],
            [
                'name' => 'Semarang Central Trans-Java Logistics Hub',
                'city' => 'Semarang',
                'country' => 'Indonesia',
                'type' => 'LAND',
                'latitude' => -6.9667000,
                'longitude' => 110.4167000,
                'timezone' => 'Asia/Jakarta',
            ]
        );

        // 3. Seed Multimodal Carriers: AIR, SEA, and LAND
        $garuda = Carrier::firstOrCreate(
            ['code' => 'GA-CARGO'],
            [
                'name' => 'Garuda Indonesia Cargo',
                'type' => 'AIR',
                'contact_email' => 'cargo@garuda-indonesia.com',
                'contact_phone' => '+62 21 2351 9999',
                'is_active' => true,
            ]
        );

        $sia = Carrier::firstOrCreate(
            ['code' => 'SQ-CARGO'],
            [
                'name' => 'Singapore Airlines Cargo',
                'type' => 'AIR',
                'contact_email' => 'cargo_ops@singaporeair.com.sg',
                'contact_phone' => '+65 6542 5588',
                'is_active' => true,
            ]
        );

        $lion = Carrier::firstOrCreate(
            ['code' => 'LION-CARGO'],
            [
                'name' => 'Lion Air Cargo Logistics',
                'type' => 'AIR',
                'contact_email' => 'cargo@lionair.co.id',
                'contact_phone' => '+62 21 6379 8000',
                'is_active' => true,
            ]
        );

        $maersk = Carrier::firstOrCreate(
            ['code' => 'MSK-SEA'],
            [
                'name' => 'Maersk Line Maritime',
                'type' => 'SEA',
                'contact_email' => 'tracking@maersk.com',
                'contact_phone' => '+65 6318 3000',
                'is_active' => true,
            ]
        );

        $one = Carrier::firstOrCreate(
            ['code' => 'ONE-LINE'],
            [
                'name' => 'Ocean Network Express (ONE)',
                'type' => 'SEA',
                'contact_email' => 'support@one-line.com',
                'contact_phone' => '+65 6890 1800',
                'is_active' => true,
            ]
        );

        $samudera = Carrier::firstOrCreate(
            ['code' => 'SMDR-SEA'],
            [
                'name' => 'Samudera Indonesia Maritime Logistics',
                'type' => 'SEA',
                'contact_email' => 'info@samudera.id',
                'contact_phone' => '+62 21 534 4887',
                'is_active' => true,
            ]
        );

        $jne = Carrier::firstOrCreate(
            ['code' => 'JNE-TRUCK'],
            [
                'name' => 'JNE Heavy Logistics Express',
                'type' => 'LAND',
                'contact_email' => 'customercare@jne.co.id',
                'contact_phone' => '+62 21 2927 8888',
                'is_active' => true,
            ]
        );

        $kalog = Carrier::firstOrCreate(
            ['code' => 'KALOG-RAIL'],
            [
                'name' => 'Kereta Api Logistik (Kalog Intermodal Rail & Truck)',
                'type' => 'LAND',
                'contact_email' => 'cs@kalogistics.co.id',
                'contact_phone' => '+62 21 3192 2299',
                'is_active' => true,
            ]
        );

        $dunex = Carrier::firstOrCreate(
            ['code' => 'DUNEX-LND'],
            [
                'name' => 'Dunex Overland Fleet Logistics',
                'type' => 'LAND',
                'contact_email' => 'fleet@dunex.co.id',
                'contact_phone' => '+62 21 460 2888',
                'is_active' => true,
            ]
        );

        // 4. Seed Demonstrative Shipments across UDARA (Air), LAUT (Sea), and DARAT (Land)

        // ==========================================
        // CORRIDOR 1: UDARA (Air) CGK -> SIN
        // Status: IN_TRANSIT (On Schedule)
        // ==========================================
        $shipment1 = Shipment::firstOrCreate(
            ['tracking_number' => 'CT-202611-AIR01'],
            [
                'reference_number' => 'PO-NTR-2026-0089',
                'customer_id' => $customer1->id,
                'carrier_id' => $sia->id,
                'origin_location_id' => $cgk->id,
                'destination_location_id' => $sin->id,
                'cargo_type' => 'High-Precision Semiconductors',
                'total_weight_kg' => 1250.50,
                'total_volume_cbm' => 4.20,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'expected_departure' => Carbon::now()->subHours(6),
                'expected_arrival' => Carbon::now()->addHours(4),
                'actual_departure' => Carbon::now()->subHours(5)->subMinutes(30),
                'estimated_arrival' => Carbon::now()->addHours(3)->addMinutes(45),
                'is_delayed' => false,
                'delay_hours' => 0.0,
                'delay_severity' => 'NONE',
                'current_latitude' => 0.1250000,
                'current_longitude' => 104.8500000,
                'current_location_name' => 'En Route Riau Archipelago Airspace (FL320)',
                'notes' => 'Temperature-controlled cargo (15-25°C). Fragile electronic components.',
                'created_by' => $staff->id,
            ]
        );

        if ($shipment1->items()->count() === 0) {
            $shipment1->items()->createMany([
                [
                    'description' => 'ASIC Wafer Processors & Microcontrollers',
                    'quantity' => 12,
                    'weight_kg' => 850.00,
                    'package_type' => 'PALLET',
                    'hs_code' => '8542.31.00',
                    'value_amount' => 145000.00,
                ],
                [
                    'description' => 'SMD Capacitors & Power IC Modules',
                    'quantity' => 20,
                    'weight_kg' => 400.50,
                    'package_type' => 'BOX',
                    'hs_code' => '8532.24.00',
                    'value_amount' => 38000.00,
                ],
            ]);
        }

        if ($shipment1->trackingEvents()->count() === 0) {
            $shipment1->trackingEvents()->createMany([
                [
                    'location_id' => $cgk->id,
                    'latitude' => $cgk->latitude,
                    'longitude' => $cgk->longitude,
                    'location_name' => $cgk->name,
                    'event_type' => 'ORDER_CREATED',
                    'status' => Shipment::STATUS_CREATED,
                    'description' => 'Air waybill generated and export booking confirmed.',
                    'recorded_at' => Carbon::now()->subHours(24),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $cgk->id,
                    'latitude' => $cgk->latitude,
                    'longitude' => $cgk->longitude,
                    'location_name' => $cgk->name,
                    'event_type' => 'BOOKING_CONFIRMED',
                    'status' => Shipment::STATUS_BOOKED,
                    'description' => 'Cargo space reserved on flight SQ-957.',
                    'recorded_at' => Carbon::now()->subHours(18),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $cgk->id,
                    'latitude' => $cgk->latitude,
                    'longitude' => $cgk->longitude,
                    'location_name' => 'CGK Air Cargo Terminal 1',
                    'event_type' => 'CARGO_PICKED_UP',
                    'status' => Shipment::STATUS_PICKED_UP,
                    'description' => 'Customs export documentation cleared and loaded onto aircraft pallet.',
                    'recorded_at' => Carbon::now()->subHours(8),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $cgk->id,
                    'latitude' => $cgk->latitude,
                    'longitude' => $cgk->longitude,
                    'location_name' => 'Bandara Soekarno-Hatta Runway 25R',
                    'event_type' => 'DEPARTED_FACILITY',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Flight departed Soekarno-Hatta Int\'l Airport en route to Singapore Changi.',
                    'recorded_at' => Carbon::now()->subHours(5)->subMinutes(30),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => null,
                    'latitude' => 0.1250000,
                    'longitude' => 104.8500000,
                    'location_name' => 'Waypoint BINTAN - Riau Airspace',
                    'event_type' => 'IN_TRANSIT_CHECKPOINT',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Radar transponder ping: Cruising at FL320, ground speed 480 knots. On schedule.',
                    'recorded_at' => Carbon::now()->subHours(2),
                    'created_by' => $staff->id,
                ],
            ]);
        }

        // ==========================================
        // CORRIDOR 2: LAUT (Sea) IDTPP -> SGSIN
        // Status: IN_TRANSIT (DELAYED with CUSTOMS_HOLD exception)
        // ==========================================
        $shipment2 = Shipment::firstOrCreate(
            ['tracking_number' => 'CT-202611-SEA02'],
            [
                'reference_number' => 'BL-MSK-992014',
                'customer_id' => $customer1->id,
                'carrier_id' => $maersk->id,
                'origin_location_id' => $priok->id,
                'destination_location_id' => $sgsin->id,
                'cargo_type' => 'Industrial Textile Fabrics & Garments',
                'total_weight_kg' => 18450.00,
                'total_volume_cbm' => 64.00,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'expected_departure' => Carbon::now()->subDays(3),
                'expected_arrival' => Carbon::now()->subHours(2),
                'actual_departure' => Carbon::now()->subDays(3)->addHours(4),
                'estimated_arrival' => Carbon::now()->addHours(26), // 28 hours later than expected -> HIGH delay!
                'is_delayed' => true,
                'delay_hours' => 28.0,
                'delay_severity' => 'HIGH',
                'current_latitude' => 1.1800000,
                'current_longitude' => 103.9500000,
                'current_location_name' => 'Singapore Strait Eastern Anchorage',
                'notes' => 'Container 40ft High-Cube #MSKU-994821. Customs inspection required.',
                'created_by' => $staff->id,
            ]
        );

        if ($shipment2->items()->count() === 0) {
            $shipment2->items()->create([
                'description' => 'Organic Cotton Yarn & High-Tenacity Polyester Fabrics',
                'quantity' => 450,
                'weight_kg' => 18450.00,
                'package_type' => 'CONTAINER',
                'hs_code' => '5208.11.00',
                'value_amount' => 82500.00,
            ]);
        }

        if ($shipment2->trackingEvents()->count() === 0) {
            $shipment2->trackingEvents()->createMany([
                [
                    'location_id' => $priok->id,
                    'latitude' => $priok->latitude,
                    'longitude' => $priok->longitude,
                    'location_name' => $priok->name,
                    'event_type' => 'ORDER_CREATED',
                    'status' => Shipment::STATUS_CREATED,
                    'description' => 'Container booking confirmed at Tanjung Priok Jakarta.',
                    'recorded_at' => Carbon::now()->subDays(5),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $priok->id,
                    'latitude' => $priok->latitude,
                    'longitude' => $priok->longitude,
                    'location_name' => 'Pelabuhan Tanjung Priok Berth 102',
                    'event_type' => 'CARGO_PICKED_UP',
                    'status' => Shipment::STATUS_PICKED_UP,
                    'description' => 'Gantry crane loaded 40ft HC container onto feeder vessel MV Maersk Nusantara.',
                    'recorded_at' => Carbon::now()->subDays(3),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $priok->id,
                    'latitude' => $priok->latitude,
                    'longitude' => $priok->longitude,
                    'location_name' => 'Jakarta Outer Bay Channel',
                    'event_type' => 'DEPARTED_FACILITY',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Vessel departed Tanjung Priok sea passage bound for Singapore.',
                    'recorded_at' => Carbon::now()->subDays(3)->addHours(4),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => null,
                    'latitude' => 1.1800000,
                    'longitude' => 103.9500000,
                    'location_name' => 'Singapore Strait Eastern Anchorage',
                    'event_type' => 'CUSTOMS_INSPECTION',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Vessel anchored awaiting border control clearance. Regulatory Customs hold initiated.',
                    'recorded_at' => Carbon::now()->subHours(14),
                    'created_by' => $staff->id,
                ],
            ]);
        }

        // Exception on Shipment 2
        ShipmentException::firstOrCreate(
            ['shipment_id' => $shipment2->id, 'exception_type' => ShipmentException::TYPE_CUSTOMS_HOLD],
            [
                'severity' => ShipmentException::SEVERITY_HIGH,
                'status' => ShipmentException::STATUS_INVESTIGATING,
                'description' => 'Random physical container inspection requested by Port Customs Authority due to harmonized HS tariff code discrepancy.',
                'reported_by' => $staff->id,
                'detected_at' => Carbon::now()->subHours(14),
            ]
        );

        // ==========================================
        // CORRIDOR 3: DARAT (Land) CDP-HUB -> IDTPP
        // Status: PICKED_UP (Cikarang Dry Port to Tanjung Priok Port)
        // ==========================================
        $shipment3 = Shipment::firstOrCreate(
            ['tracking_number' => 'CT-202611-LND03'],
            [
                'reference_number' => 'JNE-TRK-771802',
                'customer_id' => $customer2->id,
                'carrier_id' => $jne->id,
                'origin_location_id' => $cikarang->id,
                'destination_location_id' => $priok->id,
                'cargo_type' => 'Automotive Transmission Parts',
                'total_weight_kg' => 4200.00,
                'total_volume_cbm' => 14.50,
                'status' => Shipment::STATUS_PICKED_UP,
                'expected_departure' => Carbon::now()->subHours(2),
                'expected_arrival' => Carbon::now()->addHours(6),
                'actual_departure' => null,
                'estimated_arrival' => Carbon::now()->addHours(6),
                'is_delayed' => false,
                'delay_hours' => 0.0,
                'delay_severity' => 'NONE',
                'current_latitude' => $cikarang->latitude,
                'current_longitude' => $cikarang->longitude,
                'current_location_name' => 'Cikarang Dry Port Terminal Gate 3',
                'notes' => 'Heavy convoy haulage with flatbed container trailer.',
                'created_by' => $staff->id,
            ]
        );

        if ($shipment3->items()->count() === 0) {
            $shipment3->items()->create([
                'description' => 'Precision Gear Assemblies & Hydraulic Torque Converters',
                'quantity' => 8,
                'weight_kg' => 4200.00,
                'package_type' => 'CRATE',
                'hs_code' => '8708.40.11',
                'value_amount' => 67000.00,
            ]);
        }

        if ($shipment3->trackingEvents()->count() === 0) {
            $shipment3->trackingEvents()->createMany([
                [
                    'location_id' => $cikarang->id,
                    'latitude' => $cikarang->latitude,
                    'longitude' => $cikarang->longitude,
                    'location_name' => $cikarang->name,
                    'event_type' => 'ORDER_CREATED',
                    'status' => Shipment::STATUS_CREATED,
                    'description' => 'Intermodal rail & road transfer booking confirmed.',
                    'recorded_at' => Carbon::now()->subHours(12),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $cikarang->id,
                    'latitude' => $cikarang->latitude,
                    'longitude' => $cikarang->longitude,
                    'location_name' => $cikarang->name,
                    'event_type' => 'BOOKING_CONFIRMED',
                    'status' => Shipment::STATUS_BOOKED,
                    'description' => 'Driver & prime mover assigned (B 9821 PXZ).',
                    'recorded_at' => Carbon::now()->subHours(6),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $cikarang->id,
                    'latitude' => $cikarang->latitude,
                    'longitude' => $cikarang->longitude,
                    'location_name' => 'Cikarang Dry Port Terminal Gate 3',
                    'event_type' => 'CARGO_PICKED_UP',
                    'status' => Shipment::STATUS_PICKED_UP,
                    'description' => 'Container strapped and sealed. Pre-trip inspection complete.',
                    'recorded_at' => Carbon::now()->subHours(1),
                    'created_by' => $staff->id,
                ],
            ]);
        }

        // ==========================================
        // CORRIDOR 4: UDARA (Air) SIN -> KNO
        // Status: DELIVERED (Completed Lifecycle)
        // ==========================================
        $shipment4 = Shipment::firstOrCreate(
            ['tracking_number' => 'CT-202611-AIR04'],
            [
                'reference_number' => 'MED-PHARM-2026',
                'customer_id' => $customer2->id,
                'carrier_id' => $garuda->id,
                'origin_location_id' => $sin->id,
                'destination_location_id' => $kno->id,
                'cargo_type' => 'Life-Science Pharmaceuticals & Vaccines',
                'total_weight_kg' => 310.00,
                'total_volume_cbm' => 1.80,
                'status' => Shipment::STATUS_DELIVERED,
                'expected_departure' => Carbon::now()->subDays(2)->addHours(4),
                'expected_arrival' => Carbon::now()->subDays(1),
                'actual_departure' => Carbon::now()->subDays(2)->addHours(4),
                'actual_arrival' => Carbon::now()->subDays(1)->subHours(2), // Early delivery!
                'estimated_arrival' => Carbon::now()->subDays(1)->subHours(2),
                'is_delayed' => false,
                'delay_hours' => 0.0,
                'delay_severity' => 'NONE',
                'current_latitude' => $kno->latitude,
                'current_longitude' => $kno->longitude,
                'current_location_name' => 'Bandara Kualanamu Cargo Delivery Counter',
                'notes' => 'Vaccine cold chain containers delivered with intact temperature dataloggers.',
                'created_by' => $admin->id,
            ]
        );

        if ($shipment4->items()->count() === 0) {
            $shipment4->items()->create([
                'description' => 'Bio-Refrigerated Insulins & Pediatric Vaccines',
                'quantity' => 15,
                'weight_kg' => 310.00,
                'package_type' => 'BOX',
                'hs_code' => '3002.20.00',
                'value_amount' => 95000.00,
            ]);
        }

        if ($shipment4->trackingEvents()->count() === 0) {
            $shipment4->trackingEvents()->createMany([
                [
                    'location_id' => $sin->id,
                    'latitude' => $sin->latitude,
                    'longitude' => $sin->longitude,
                    'location_name' => $sin->name,
                    'event_type' => 'ORDER_CREATED',
                    'status' => Shipment::STATUS_CREATED,
                    'description' => 'Priority biomedical airway bill lodged at Changi.',
                    'recorded_at' => Carbon::now()->subDays(3),
                    'created_by' => $admin->id,
                ],
                [
                    'location_id' => $sin->id,
                    'latitude' => $sin->latitude,
                    'longitude' => $sin->longitude,
                    'location_name' => $sin->name,
                    'event_type' => 'BOOKING_CONFIRMED',
                    'status' => Shipment::STATUS_BOOKED,
                    'description' => 'Cold storage bay reserved on GA-853.',
                    'recorded_at' => Carbon::now()->subDays(2)->subHours(8),
                    'created_by' => $admin->id,
                ],
                [
                    'location_id' => $sin->id,
                    'latitude' => $sin->latitude,
                    'longitude' => $sin->longitude,
                    'location_name' => 'Changi Airfreight Centre (CAC)',
                    'event_type' => 'CARGO_PICKED_UP',
                    'status' => Shipment::STATUS_PICKED_UP,
                    'description' => 'Refrigeration unit verified at 4.2°C.',
                    'recorded_at' => Carbon::now()->subDays(2)->subHours(2),
                    'created_by' => $admin->id,
                ],
                [
                    'location_id' => $sin->id,
                    'latitude' => $sin->latitude,
                    'longitude' => $sin->longitude,
                    'location_name' => 'Singapore Changi Runway 02L',
                    'event_type' => 'DEPARTED_FACILITY',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Airborne outbound towards North Sumatra.',
                    'recorded_at' => Carbon::now()->subDays(2)->addHours(4),
                    'created_by' => $admin->id,
                ],
                [
                    'location_id' => $kno->id,
                    'latitude' => $kno->latitude,
                    'longitude' => $kno->longitude,
                    'location_name' => $kno->name,
                    'event_type' => 'ARRIVED_DESTINATION',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Flight touched down at Kualanamu International Airport.',
                    'recorded_at' => Carbon::now()->subDays(1)->subHours(4),
                    'created_by' => $admin->id,
                ],
                [
                    'location_id' => $kno->id,
                    'latitude' => $kno->latitude,
                    'longitude' => $kno->longitude,
                    'location_name' => 'Bandara Kualanamu Cargo Delivery Counter',
                    'event_type' => 'DELIVERED',
                    'status' => Shipment::STATUS_DELIVERED,
                    'description' => 'Consignee PT Farmasi Prima received cargo in good condition with sign-off.',
                    'recorded_at' => Carbon::now()->subDays(1)->subHours(2),
                    'created_by' => $admin->id,
                ],
            ]);
        }

        // ==========================================
        // CORRIDOR 5: LAUT (Sea) IDBLW -> IDTPP
        // Status: BOOKED
        // ==========================================
        $shipment5 = Shipment::firstOrCreate(
            ['tracking_number' => 'CT-202611-SEA05'],
            [
                'reference_number' => 'BL-ONE-552109',
                'customer_id' => $customer1->id,
                'carrier_id' => $one->id,
                'origin_location_id' => $belawan->id,
                'destination_location_id' => $priok->id,
                'cargo_type' => 'Refined Palm Oil in Flexitanks',
                'total_weight_kg' => 24000.00,
                'total_volume_cbm' => 28.00,
                'status' => Shipment::STATUS_BOOKED,
                'expected_departure' => Carbon::now()->addDays(1),
                'expected_arrival' => Carbon::now()->addDays(5),
                'actual_departure' => null,
                'estimated_arrival' => Carbon::now()->addDays(5),
                'is_delayed' => false,
                'delay_hours' => 0.0,
                'delay_severity' => 'NONE',
                'current_latitude' => $belawan->latitude,
                'current_longitude' => $belawan->longitude,
                'current_location_name' => 'Pelabuhan Belawan Container Yard B',
                'notes' => 'Flexitank ISO container. Non-hazardous food-grade liquid.',
                'created_by' => $staff->id,
            ]
        );

        if ($shipment5->items()->count() === 0) {
            $shipment5->items()->create([
                'description' => 'Food Grade Crude Refined Palm Olein',
                'quantity' => 1,
                'weight_kg' => 24000.00,
                'package_type' => 'CONTAINER',
                'hs_code' => '1511.90.20',
                'value_amount' => 26500.00,
            ]);
        }

        if ($shipment5->trackingEvents()->count() === 0) {
            $shipment5->trackingEvents()->createMany([
                [
                    'location_id' => $belawan->id,
                    'latitude' => $belawan->latitude,
                    'longitude' => $belawan->longitude,
                    'location_name' => $belawan->name,
                    'event_type' => 'ORDER_CREATED',
                    'status' => Shipment::STATUS_CREATED,
                    'description' => 'Booking request submitted for domestic coastal shipping.',
                    'recorded_at' => Carbon::now()->subHours(10),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $belawan->id,
                    'latitude' => $belawan->latitude,
                    'longitude' => $belawan->longitude,
                    'location_name' => 'Pelabuhan Belawan Container Yard B',
                    'event_type' => 'BOOKING_CONFIRMED',
                    'status' => Shipment::STATUS_BOOKED,
                    'description' => 'Container stacking slot assigned. Vessel arrival expected tomorrow.',
                    'recorded_at' => Carbon::now()->subHours(2),
                    'created_by' => $staff->id,
                ],
            ]);
        }

        // ==========================================
        // CORRIDOR 6: DARAT (Land) JKT-HUB -> SUB-LAND
        // Trans-Java Overland Corridor
        // Status: IN_TRANSIT (On Schedule)
        // ==========================================
        $shipment6 = Shipment::firstOrCreate(
            ['tracking_number' => 'CT-202611-LND06'],
            [
                'reference_number' => 'KLG-EXP-889102',
                'customer_id' => $customer3->id,
                'carrier_id' => $kalog->id,
                'origin_location_id' => $jktHub->id,
                'destination_location_id' => $subLand->id,
                'cargo_type' => 'Heavy Industrial Machine Spare Parts & Bearings',
                'total_weight_kg' => 8600.00,
                'total_volume_cbm' => 22.40,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'expected_departure' => Carbon::now()->subHours(14),
                'expected_arrival' => Carbon::now()->addHours(10),
                'actual_departure' => Carbon::now()->subHours(14),
                'estimated_arrival' => Carbon::now()->addHours(8), // 2 hours ahead of schedule!
                'is_delayed' => false,
                'delay_hours' => 0.0,
                'delay_severity' => 'NONE',
                'current_latitude' => -6.9667000,
                'current_longitude' => 110.4167000,
                'current_location_name' => 'Semarang Central Trans-Java Toll Waypoint',
                'notes' => 'Direct Trans-Java freight convoy. GPS-tracked prime mover with air-suspension.',
                'created_by' => $staff->id,
            ]
        );

        if ($shipment6->items()->count() === 0) {
            $shipment6->items()->createMany([
                [
                    'description' => 'Heavy Helical Gearboxes & Rolling Bearings',
                    'quantity' => 6,
                    'weight_kg' => 5200.00,
                    'package_type' => 'CRATE',
                    'hs_code' => '8483.40.00',
                    'value_amount' => 54000.00,
                ],
                [
                    'description' => 'Industrial Hydraulic Cylinders & Valves',
                    'quantity' => 10,
                    'weight_kg' => 3400.00,
                    'package_type' => 'PALLET',
                    'hs_code' => '8412.21.00',
                    'value_amount' => 41500.00,
                ],
            ]);
        }

        if ($shipment6->trackingEvents()->count() === 0) {
            $shipment6->trackingEvents()->createMany([
                [
                    'location_id' => $jktHub->id,
                    'latitude' => $jktHub->latitude,
                    'longitude' => $jktHub->longitude,
                    'location_name' => $jktHub->name,
                    'event_type' => 'ORDER_CREATED',
                    'status' => Shipment::STATUS_CREATED,
                    'description' => 'Trans-Java express freight booking registered at Jakarta Central Hub.',
                    'recorded_at' => Carbon::now()->subHours(20),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $jktHub->id,
                    'latitude' => $jktHub->latitude,
                    'longitude' => $jktHub->longitude,
                    'location_name' => 'Cakung Intermodal Loading Dock 4',
                    'event_type' => 'CARGO_PICKED_UP',
                    'status' => Shipment::STATUS_PICKED_UP,
                    'description' => 'Machinery pallets secured with ratchet tie-down straps.',
                    'recorded_at' => Carbon::now()->subHours(15),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $jktHub->id,
                    'latitude' => $jktHub->latitude,
                    'longitude' => $jktHub->longitude,
                    'location_name' => 'Jakarta Outer Ring Road Toll Gate',
                    'event_type' => 'DEPARTED_FACILITY',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Convoy entered Jakarta-Cikampek Elevated Toll Road outbound East.',
                    'recorded_at' => Carbon::now()->subHours(14),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => null,
                    'latitude' => -6.7226000,
                    'longitude' => 108.5528000,
                    'location_name' => 'Cirebon Palimanan Rest Area KM 207',
                    'event_type' => 'TRANSIT_CHECKPOINT',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Driver mandatory rest break and tire pressure diagnostic passed.',
                    'recorded_at' => Carbon::now()->subHours(7),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $smgHub->id,
                    'latitude' => $smgHub->latitude,
                    'longitude' => $smgHub->longitude,
                    'location_name' => $smgHub->name,
                    'event_type' => 'WAYPOINT_PASSED',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Passed Semarang Hub corridor. Proceeding via Trans-Java Toll towards Surabaya.',
                    'recorded_at' => Carbon::now()->subHours(2),
                    'created_by' => $staff->id,
                ],
            ]);
        }

        // ==========================================
        // CORRIDOR 7: LAUT (Sea) IDTPR -> IDMAK
        // Status: IN_TRANSIT (DELAYED with WEATHER_DELAY exception)
        // ==========================================
        $shipment7 = Shipment::firstOrCreate(
            ['tracking_number' => 'CT-202611-SEA07'],
            [
                'reference_number' => 'BL-SMDR-440219',
                'customer_id' => $customer3->id,
                'carrier_id' => $samudera->id,
                'origin_location_id' => $perak->id,
                'destination_location_id' => $makassar->id,
                'cargo_type' => 'Packaged FMCG Foods & Dairy Beverages',
                'total_weight_kg' => 21500.00,
                'total_volume_cbm' => 58.00,
                'status' => Shipment::STATUS_IN_TRANSIT,
                'expected_departure' => Carbon::now()->subDays(2),
                'expected_arrival' => Carbon::now()->addHours(6),
                'actual_departure' => Carbon::now()->subDays(2)->addHours(3),
                'estimated_arrival' => Carbon::now()->addHours(20), // 14 hours delayed (MEDIUM)
                'is_delayed' => true,
                'delay_hours' => 14.0,
                'delay_severity' => 'MEDIUM',
                'current_latitude' => -5.8500000,
                'current_longitude' => 116.4200000,
                'current_location_name' => 'Java Sea / Masalembu Marine Passage',
                'notes' => 'Inter-island domestic container shipment. Heavy sea swell caution.',
                'created_by' => $staff->id,
            ]
        );

        if ($shipment7->items()->count() === 0) {
            $shipment7->items()->create([
                'description' => 'Ultra-High Temperature (UHT) Milk & Packaged Biscuits',
                'quantity' => 1200,
                'weight_kg' => 21500.00,
                'package_type' => 'CONTAINER',
                'hs_code' => '1905.31.00',
                'value_amount' => 48000.00,
            ]);
        }

        if ($shipment7->trackingEvents()->count() === 0) {
            $shipment7->trackingEvents()->createMany([
                [
                    'location_id' => $perak->id,
                    'latitude' => $perak->latitude,
                    'longitude' => $perak->longitude,
                    'location_name' => $perak->name,
                    'event_type' => 'ORDER_CREATED',
                    'status' => Shipment::STATUS_CREATED,
                    'description' => 'Container load manifest registered at Tanjung Perak.',
                    'recorded_at' => Carbon::now()->subDays(3),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $perak->id,
                    'latitude' => $perak->latitude,
                    'longitude' => $perak->longitude,
                    'location_name' => 'Pelabuhan Tanjung Perak Pier Jamrud',
                    'event_type' => 'CARGO_PICKED_UP',
                    'status' => Shipment::STATUS_PICKED_UP,
                    'description' => 'Container hoisted aboard container feeder KM Samudera Mas.',
                    'recorded_at' => Carbon::now()->subDays(2),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => $perak->id,
                    'latitude' => $perak->latitude,
                    'longitude' => $perak->longitude,
                    'location_name' => 'Madura Strait Outer Buoy',
                    'event_type' => 'DEPARTED_FACILITY',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'Vessel exited Surabaya maritime pilot zone.',
                    'recorded_at' => Carbon::now()->subDays(2)->addHours(3),
                    'created_by' => $staff->id,
                ],
                [
                    'location_id' => null,
                    'latitude' => -5.8500000,
                    'longitude' => 116.4200000,
                    'location_name' => 'Java Sea Masalembu Coordinates',
                    'event_type' => 'WEATHER_SLOWDOWN',
                    'status' => Shipment::STATUS_IN_TRANSIT,
                    'description' => 'High tropical waves (3.5m) and convective squalls. Captain reduced cruising speed to 9 knots for maritime safety.',
                    'recorded_at' => Carbon::now()->subHours(6),
                    'created_by' => $staff->id,
                ],
            ]);
        }

        // Exception on Shipment 7: WEATHER_DELAY
        ShipmentException::firstOrCreate(
            ['shipment_id' => $shipment7->id, 'exception_type' => ShipmentException::TYPE_WEATHER_DELAY],
            [
                'severity' => ShipmentException::SEVERITY_MEDIUM,
                'status' => ShipmentException::STATUS_OPEN,
                'description' => 'Vessel speed throttle reduction due to adverse meteorological squalls and sea swells in Java Sea.',
                'reported_by' => $staff->id,
                'detected_at' => Carbon::now()->subHours(6),
            ]
        );

        // ==========================================
        // 5. Seed In-App Notifications (Role-Based for Admin, Staff, Customer)
        // ==========================================

        // --- A. NOTIFIKASI KHUSUS ROLE: ADMINISTRATOR ---
        Notification::firstOrCreate(
            ['user_id' => $admin->id, 'title' => 'Eskalasi Insiden [HIGH]: CUSTOMS_HOLD'],
            [
                'shipment_id' => $shipment2->id,
                'message' => 'Peringatan Sistem: Konsinyasi #CT-202611-SEA02 tertahan di Otoritas Pabean Pelabuhan Singapura. Diperlukan eskalasi manifest digital.',
                'type' => 'danger',
                'link_url' => route('shipments.show', $shipment2->id),
                'is_read' => false,
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $admin->id, 'title' => 'Audit Delay Deteksi: Koridor Laut Jawa'],
            [
                'shipment_id' => $shipment7->id,
                'message' => 'Keterlambatan rute maritim terdeteksi melebihi ambang batas SLA (>14 Jam) akibat cuaca ekstrem di perairan Masalembu.',
                'type' => 'warning',
                'link_url' => route('shipments.show', $shipment7->id),
                'is_read' => false,
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $admin->id, 'title' => 'Pendaftaran Akun Pelanggan Baru Terverifikasi'],
            [
                'shipment_id' => null,
                'message' => 'Pelanggan korporat baru PT Bali Boga Eksport (I Made Wijaya) telah berhasil mendaftar dan akun aktif.',
                'type' => 'info',
                'link_url' => route('users.index'),
                'is_read' => true,
                'read_at' => Carbon::now()->subDays(1),
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $admin->id, 'title' => 'Konsinyasi Multimoda Selesai Siklus'],
            [
                'shipment_id' => $shipment4->id,
                'message' => 'Pengiriman internasional udara #CT-202611-AIR04 telah selesai diantar ke terminal Kualanamu dan seluruh berkas e-Waybill tervalidasi.',
                'type' => 'success',
                'link_url' => route('shipments.show', $shipment4->id),
                'is_read' => true,
                'read_at' => Carbon::now()->subHours(8),
            ]
        );

        // --- B. NOTIFIKASI KHUSUS ROLE: STAFF OPERASIONAL ---
        Notification::firstOrCreate(
            ['user_id' => $staff->id, 'title' => 'Tindakan Diperlukan: Mitigasi Kendala Bea Cukai'],
            [
                'shipment_id' => $shipment2->id,
                'message' => 'Mohon segera hubungi agen darat di Pelabuhan Singapura untuk menyerahkan dokumen pelengkap kargo #CT-202611-SEA02.',
                'type' => 'danger',
                'link_url' => route('shipments.show', $shipment2->id),
                'is_read' => false,
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $staff->id, 'title' => 'Tugas Penjemputan Armada Kargo Darat'],
            [
                'shipment_id' => $shipment3->id,
                'message' => 'Jadwalkan armada truk kontainer untuk penjemputan konsinyasi #CT-202611-LND03 di Cikarang Dry Port hari ini.',
                'type' => 'warning',
                'link_url' => route('shipments.show', $shipment3->id),
                'is_read' => false,
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $staff->id, 'title' => 'Verifikasi Checkpoint: Penerbangan Tiba di Changi'],
            [
                'shipment_id' => $shipment1->id,
                'message' => 'Penerbangan kargo udara Garuda Indonesia GA-8822 telah mendarat. Mohon verifikasi kondisi kargo di terminal kedatangan.',
                'type' => 'info',
                'link_url' => route('shipments.show', $shipment1->id),
                'is_read' => true,
                'read_at' => Carbon::now()->subHours(2),
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $staff->id, 'title' => 'Bongkar Muat Berhasil: Kargo Surabaya Rungkut'],
            [
                'shipment_id' => $shipment6->id,
                'message' => 'Proses unloading kargo darat #CT-202611-LND06 telah selesai tanpa kerusakan fisik dan tanda terima digital telah diunggah.',
                'type' => 'success',
                'link_url' => route('shipments.show', $shipment6->id),
                'is_read' => true,
                'read_at' => Carbon::now()->subHours(4),
            ]
        );

        // --- C. NOTIFIKASI KHUSUS ROLE: CUSTOMER (PELANGGAN) ---
        Notification::firstOrCreate(
            ['user_id' => $customer1->id, 'title' => 'Pemberitahuan Kendala: Customs Hold Detected'],
            [
                'shipment_id' => $shipment2->id,
                'message' => 'Pengiriman Anda #CT-202611-SEA02 sedang dalam pemeriksaan kepabeanan di Otoritas Singapura. Tim kami sedang mendampingi proses verifikasi.',
                'type' => 'danger',
                'link_url' => route('shipments.show', $shipment2->id),
                'is_read' => false,
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $customer1->id, 'title' => 'Kargo Dalam Perjalanan: Soekarno-Hatta ke Changi'],
            [
                'shipment_id' => $shipment1->id,
                'message' => 'Penerbangan kargo Anda telah berangkat dari Bandara Soekarno-Hatta (CGK) menuju Bandara Changi Singapura (SIN).',
                'type' => 'info',
                'link_url' => route('shipments.show', $shipment1->id),
                'is_read' => true,
                'read_at' => Carbon::now()->subHours(3),
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $customer2->id, 'title' => 'Kargo Anda Berhasil Diterima di Tujuan'],
            [
                'shipment_id' => $shipment4->id,
                'message' => 'Konsinyasi kargo udara #CT-202611-AIR04 telah diterima secara utuh di Bandara Kualanamu (KNO). Terima kasih telah mempercayai CargoTrace.',
                'type' => 'success',
                'link_url' => route('shipments.show', $shipment4->id),
                'is_read' => true,
                'read_at' => Carbon::now()->subDays(1),
            ]
        );

        Notification::firstOrCreate(
            ['user_id' => $customer3->id, 'title' => 'Informasi Penyesuaian ETA: Cuaca Laut Jawa'],
            [
                'shipment_id' => $shipment7->id,
                'message' => 'Kapal pengangkut kargo Anda menyesuaikan kecepatan jelajah demi keselamatan akibat gelombang tinggi di Laut Jawa. Estimasi kedatangan telah diperbarui.',
                'type' => 'warning',
                'link_url' => route('shipments.show', $shipment7->id),
                'is_read' => false,
            ]
        );

        // ==========================================
        // 6. Seed Audit Logs
        // ==========================================
        AuditLog::record('CREATED', $shipment1, null, $shipment1->toArray());
        AuditLog::record('STATUS_CHANGE', $shipment1, ['status' => 'PICKED_UP'], ['status' => 'IN_TRANSIT']);
        AuditLog::record('CREATED', $shipment2, null, $shipment2->toArray());
        AuditLog::record('EXCEPTION_REPORTED', $shipment2, null, ['exception' => 'CUSTOMS_HOLD', 'severity' => 'HIGH']);
        AuditLog::record('CREATED', $shipment6, null, $shipment6->toArray());
        AuditLog::record('STATUS_CHANGE', $shipment6, ['status' => 'PICKED_UP'], ['status' => 'IN_TRANSIT']);
        AuditLog::record('CREATED', $shipment4, null, $shipment4->toArray());
        AuditLog::record('STATUS_CHANGE', $shipment4, ['status' => 'IN_TRANSIT'], ['status' => 'DELIVERED']);
    }
}
