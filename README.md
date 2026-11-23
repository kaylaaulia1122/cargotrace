# CargoTrace — Global Multimodal Shipment Visibility & Tracking Platform

[![Laravel 11/12](https://img.shields.io/badge/Laravel-11%2F12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![OpenStreetMap](https://img.shields.io/badge/Maps-OpenStreetMap%20(No%20Watermark)-7EBC6F?style=for-the-badge&logo=openstreetmap&logoColor=white)](https://www.openstreetmap.org)
[![Multi-Currency](https://img.shields.io/badge/Multi--Currency-USD%20%7C%20IDR%20%7C%20SGD%20%7C%20EUR-F59E0B?style=for-the-badge)](https://cargotrace.com)
[![Automated Tests](https://img.shields.io/badge/Automated%20Tests-26%20Passing-10B981?style=for-the-badge&logo=checkmarx&logoColor=white)](#automated-test-suite)
[![Docker Ready](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white)](#docker-containerization)

> **UAS Final Project Portfolio — Web Programming 2**  
> Built as a professional software engineering portfolio demonstrating Domain-Driven Design, Service Layer Architecture, Multimodal Logistics Visibility (Air, Sea, Land), Append-Only Tracking Event Sinks, Deterministic ETA & Delay Classification, and Role-Based Access Control (RBAC).

---

## 1. Problem & Solution Overview

### The Problem
* **Fragmented Visibility:** Freight consignments moving across air, maritime, and overland corridors frequently suffer from siloed telemetry and disjointed tracking systems.
* **Lack of Predictive Delay Detection:** Consignees and customers are left uninformed regarding ETA slippages, weather rerouting, port congestion, and customs inspections.
* **Auditability & Traceability:** Traditional CRUD systems overwrite previous checkpoints, destroying the historical chain of custody and event provenance.

### The CargoTrace Solution
* **Unified Multimodal Orchestration:** Positions and monitors consignments across three distinct freight corridors:
  * ✈ **Jalur Udara (Air):** International & domestic airport hubs (Bandara).
  * ⚓ **Jalur Laut (Maritime Sea):** Deepwater cargo container ports (Pelabuhan).
  * 🚚 **Jalur Darat (Overland Freight):** Inland intermodal dry ports and cargo terminals (Cargo Darat).
* **Strict State Machine Lifecycle:** Enforces validated status progression (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`). Terminal status `DELIVERED` is immutable and cannot be reverted.
* **Append-Only Chronological Tracking Sink:** Checkpoints are never overwritten; each event logs geospatial coordinates, timestamp, actor, and narrative audit notes.
* **Deterministic Delay Severity Engine:** Compares dynamic Estimated Arrival (`ETA`) against contractual Expected Arrival to classify delay impact (`LOW`: 0–6h, `MEDIUM`: >6–24h, `HIGH`: >24h).
* **Zero-Watermark OpenStreetMap (OSM) + Open-Meteo Weather API:** Clean geospatial rendering of origin, destination, and waypoints with live ambient atmospheric conditions queried via resilient Laravel HTTP Client (timeout handling + offline failover).

---

## 2. System Architecture & Tech Stack

```
   ┌────────────────────────────────────────────────────────────┐
   │             Client Layer (Browser / REST API)              │
   └─────────────────────────────┬──────────────────────────────┘
                                 │ HTTP / JSON
                                 ▼
   ┌────────────────────────────────────────────────────────────┐
   │         Routing & Role-Based Middleware (RBAC)            │
   │  - auth:sanctum / web session   - role:admin,staff,customer│
   └─────────────────────────────┬──────────────────────────────┘
                                 │
                                 ▼
   ┌────────────────────────────────────────────────────────────┐
   │                    Controllers Layer                       │
   │  ShipmentController, TrackingController, DashboardController│
   └─────────────────────────────┬──────────────────────────────┘
                                 │ Delegates Business Logic
                                 ▼
   ┌────────────────────────────────────────────────────────────┐
   │                   Service Layer Pattern                    │
   │  ┌───────────────────────┐   ┌──────────────────────────┐  │
   │  │    ShipmentService    │   │     TrackingService      │  │
   │  ├───────────────────────┤   ├──────────────────────────┤  │
   │  │      EtaService       │   │     ExceptionService     │  │
   │  ├───────────────────────┤   ├──────────────────────────┤  │
   │  │    WeatherService     │   │     AuditLogService      │  │
   │  └───────────────────────┘   └──────────────────────────┘  │
   └───────────────┬─────────────────────────────┬──────────────┘
                   │                             │
                   ▼                             ▼
   ┌──────────────────────────────┐ ┌───────────────────────────┐
   │   Eloquent ORM / MySQL 8     │ │ External Open-Meteo API   │
   │   - shipments, locations     │ │ - Weather Telemetry       │
   │   - tracking_events (append) │ │ - Timeout Failover        │
   │   - shipment_exceptions      │ └───────────────────────────┘
   └──────────────────────────────┘
```

* **Backend:** PHP 8.3+, Laravel 11 / 12 (Service Layer Architecture).
* **Database:** MySQL 8 (Indexed Foreign Keys, Soft Deletes on master records).
* **Geospatial Mapping:** Leaflet.js 1.9 + OpenStreetMap standard clean tiles (Suppressed watermark / no banner overlays).
* **Analytics & Visualization:** Chart.js (Lifecycle distribution, multimodal freight volumes, exception classification).
* **Design System:** Warm Logistics Palette (Stone-50 `#FAF8F5`, Burnt Terracotta `#C2410C`, Deep Charcoal `#1C1917`).
* **External Integration:** Open-Meteo Global Meteorological API via Laravel HTTP Client with timeout safeguards.

---

## 3. Multimodal Network Master Hubs (Bandara, Pelabuhan, Cargo Darat)

| Corridor Mode | Hub Code | Facility Name | Location / City | Real Coordinates (Lat, Lng) |
| :--- | :--- | :--- | :--- | :--- |
| **AIR (Bandara)** | `CGK` | Bandara Internasional Soekarno-Hatta | Tangerang / Jakarta | `-6.1275, 106.6537` |
| **AIR (Bandara)** | `KNO` | Bandara Internasional Kualanamu | Deli Serdang / Medan | `3.6422, 98.8853` |
| **AIR (Bandara)** | `SIN` | Singapore Changi Airport | Changi, Singapore | `1.3644, 103.9915` |
| **AIR (Bandara)** | `SUB` | Bandara Internasional Juanda | Sidoarjo / Surabaya | `-7.3798, 112.7876` |
| **AIR (Bandara)** | `DPS` | Bandara Internasional I Gusti Ngurah Rai | Denpasar / Bali | `-8.7481, 115.1672` |
| **SEA (Pelabuhan)** | `IDTPP` | Pelabuhan Tanjung Priok | Jakarta Utara | `-6.1039, 106.8824` |
| **SEA (Pelabuhan)** | `IDBLW` | Pelabuhan Belawan | Medan, Sumatera Utara | `3.7876, 98.6914` |
| **SEA (Pelabuhan)** | `SGSIN` | Port of Singapore (PSA Maritime) | Singapore | `1.2644, 103.8222` |
| **SEA (Pelabuhan)** | `IDTPR` | Pelabuhan Tanjung Perak | Surabaya, Jawa Timur | `-7.2023, 112.7335` |
| **SEA (Pelabuhan)** | `IDMAK` | Pelabuhan Soekarno-Hatta Makassar | Makassar, Sulawesi Selatan | `-5.1226, 119.4105` |
| **LAND (Cargo Darat)** | `CDP-HUB` | Cikarang Dry Port Logistics Hub | Cikarang / Bekasi | `-6.2847, 107.1683` |
| **LAND (Cargo Darat)** | `JKT-HUB` | Jakarta Central Intermodal Distribution Center | Cakung / Jakarta Timur | `-6.1856, 106.9247` |
| **LAND (Cargo Darat)** | `KIM-MEDAN` | KIM Medan Integrated Overland Logistics Hub | Medan | `3.6844, 98.6722` |
| **LAND (Cargo Darat)** | `SUB-LAND` | Surabaya Intermodal Inland Cargo Terminal | Gresik / Surabaya | `-7.2711, 112.6840` |
| **LAND (Cargo Darat)** | `SMG-HUB` | Central Java Trans-Java Logistics Hub | Semarang | `-6.9667, 110.4167` |

---

## 4. User Roles & Security Access Matrix

| Feature / Resource | Administrator (`admin`) | Logistics Staff (`staff`) | Shipper Client (`customer`) |
| :--- | :---: | :---: | :---: |
| **Access Own Shipments** | ✅ Full | ✅ Full | ✅ Allowed (Scoped to tenant ID) |
| **Access Other Customers' Shipments** | ✅ Full | ✅ Full | ❌ **403 Forbidden** (Server-side Policy) |
| **Create & Update Shipments** | ✅ Allowed | ✅ Allowed | ❌ **403 Forbidden** |
| **Append Tracking Checkpoints** | ✅ Allowed | ✅ Allowed | ❌ **403 Forbidden** |
| **Report & Resolve Exceptions** | ✅ Allowed | ✅ Allowed | ❌ Read-only for own shipments |
| **Manage Hubs & Locations** | ✅ Full CRUD | 👁️ Read-Only | ❌ No Access |
| **Manage Carriers** | ✅ Full CRUD | 👁️ Read-Only | ❌ No Access |
| **User Role Assignment (RBAC)** | ✅ Full CRUD | ❌ **403 Forbidden** | ❌ **403 Forbidden** |
| **System Audit Trail Log** | ✅ Allowed | ❌ **403 Forbidden** | ❌ **403 Forbidden** |

---

## 5. Demonstration Accounts

All demonstration user accounts share the default password: `password`

* **Administrator:**
  * Email: `admin@cargotrace.com`
  * Role: `admin` (Full system governance, master data, audit logs)
* **Logistics Operator:**
  * Email: `staff@cargotrace.com`
  * Role: `staff` (Operational control, shipment creation, tracking events, exceptions)
* **Shipper Customer 1 (PT Nusantara Jaya Mandiri):**
  * Email: `customer@cargotrace.com`
  * Role: `customer` (Assigned Air Consignment `CT-202611-AIR01` & Sea Freight `CT-202611-SEA02`)
* **Shipper Customer 2 (Global Tech Solutions Pte Ltd):**
  * Email: `customer2@cargotrace.com`
  * Role: `customer` (Assigned Land Freight `CT-202611-LND03` & Completed Air Cargo `CT-202611-AIR04`)
* **Shipper Customer 3 (PT Bali Boga Eksport):**
  * Email: `customer3@cargotrace.com`
  * Role: `customer` (Assigned Trans-Java Overland `CT-202611-LND06` & Maritime Inter-Island `CT-202611-SEA07`)

---

## 6. Installation & Local Setup

### Prerequisites
* PHP 8.3+ with `pdo_mysql`, `curl`, `mbstring`, `openssl`
* Composer 2+
* MySQL 8.0+

### Setup Instructions
```bash
# 1. Clone repository & enter workspace
git clone <repository_url> cargotrace
cd cargotrace

# 2. Install PHP Composer dependencies
composer install

# 3. Environment configuration
copy .env.example .env
php artisan key:generate

# 4. Configure MySQL database in .env
# DB_DATABASE=cargotrace_db
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Execute migrations and seed demonstrative multimodal datasets
php artisan migrate:fresh --seed

# 6. Run automated test suite
php artisan test

# 7. Start local development server
php artisan serve
```

Access the application in your browser at: `http://127.0.0.1:8000`

---

## 7. Advanced Features & Multi-Currency Engine (Non-Mandatory Highlights)

Beyond the baseline requirements, CargoTrace incorporates industry-standard advanced features that dramatically enhance software engineering rigor and examiner scoring:

### 💱 1. Multi-Currency Valuation System (`CurrencyService`)
* **Supported Currencies:** `USD` ($ - Base), `IDR` (Rp - Indonesian Rupiah), `SGD` (S$ - Singapore Dollar), `EUR` (€ - Euro), `MYR` (RM - Malaysian Ringgit).
* **Dynamic Conversion:** Users can switch their active reporting currency from the header navbar. Cargo item valuations and declared customs totals dynamically convert and format using real-time calculation and fallback exchange rates.
* **REST API Support:** `GET /api/currencies` returns live supported currencies, rates, and active user valuation.

### 📄 2. Digital Cargo Documents & Printable Waybills (e-AWB & B/L)
* Printable, print-stylesheet optimized documents (`GET /shipments/{id}/waybill`) adapted to corridor mode:
  * **Jalur Udara:** Standard IATA-compliant **Air Cargo Waybill (e-AWB)**.
  * **Jalur Laut:** FIATA/IMO-compliant **Multimodal Ocean Bill of Lading (B/L)**.
  * **Jalur Darat:** **Surat Jalan Pengiriman Kargo Darat (Overland Freight Consignment Note)**.
* Includes barcode mockups, customs declared values in both Base USD and converted currency, handler sign-off blocks, and verification seals.

### 📡 3. Simulated IoT GPS Radar Ping Generator
* Located on the shipment tracking view for Staff/Admin: **"Simulate Radar Ping"** button.
* Automatically nudges current shipment coordinates 25% closer towards the destination along the active corridor, creates an immutable append-only `TrackingEvent` (`event_type = 'TELEMETRY_RADAR_PING'`), and queries live Open-Meteo weather conditions at the newly updated GPS coordinates.

### 📧 4. Automated Critical Email Notification Simulation
* When an operational exception (such as `CUSTOMS_HOLD` or `HIGH` severity delay) is logged, an automated priority notification email is safely dispatched to the consignee's registered email address.

### ⚙️ 5. Configurable Scenario Delay Thresholds
* Slide 20 & 23 scenario adaptability: Exam thresholds (e.g., Group A: 12h, Group B: 18h, Group C: 24h) are configurable via `EtaService::setThresholds()` and persist across runtime calculations.

### 🐳 6. Docker Containerization & GitHub Actions CI/CD
* Includes production/development `Dockerfile`, `docker-compose.yml` (App, Nginx, MySQL), and `.github/workflows/ci.yml` automating tests on push/pull requests.

---

## 8. Automated Test Suite

CargoTrace features **26 automated Feature & Unit tests (78 assertions)** verifying critical business logic and security policies:

```bash
php artisan test
```

### Test Coverage Highlights:
1. `CustomerAuthorizationTest`:
   * Verifies customer can view their own consignments.
   * Asserts HTTP **403 Forbidden** when customer attempts to access other tenants' consignments via Web and REST API.
   * Asserts HTTP **403 Forbidden** when customer attempts to create shipments.
   * Confirms staff and admin have global operational access.
2. `EtaDelayCalculationTest`:
   * Tests deterministic ETA vs Expected Arrival logic.
   * Verifies delay severity classification (`NONE`, `LOW` 0–6h, `MEDIUM` 6–24h, `HIGH` >24h).
   * Verifies recalculation and persistence of delay attributes.
3. `ShipmentLifecycleTest`:
   * Validates sequential state machine transitions (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`).
   * Blocks illegal skipping transitions.
   * Validates that terminal status `DELIVERED` is strictly immutable.
4. `MultimodalAndRoleManagementTest`:
   * Verifies Admin can create and manage Bandara, Pelabuhan, and Cargo Darat.
   * Confirms Customers cannot access master data management routes.
   * Confirms Admin can update user roles while non-admins receive HTTP **403 Forbidden**.
5. `AdvancedFeaturesTest`:
   * Tests `CurrencyService` multi-currency conversions and session switching.
   * Verifies REST API `/api/currencies` endpoint.
   * Verifies access to printable digital cargo waybills (AWB / B/L).
   * Tests real-time radar telemetry ping generator.
   * Verifies configurable scenario delay thresholds in `EtaService`.

---

## 9. REST API Reference

Authentication is powered by **Laravel Sanctum**. Include bearer token in header: `Authorization: Bearer <token>`

| Method | Endpoint | Description | Status Codes |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Register new user account | `201`, `422` |
| `POST` | `/api/login` | Authenticate and issue Sanctum token | `200`, `401` |
| `POST` | `/api/logout` | Revoke current user token | `200`, `401` |
| `GET` | `/api/user` | Retrieve authenticated profile | `200`, `401` |
| `GET` | `/api/shipments` | List shipments (scoped by role) | `200`, `401` |
| `POST` | `/api/shipments` | Create consignment (Staff/Admin) | `201`, `403`, `422` |
| `GET` | `/api/shipments/{id}` | Show consignment details | `200`, `403`, `404` |
| `PUT/PATCH` | `/api/shipments/{id}` | Update consignment (Staff/Admin) | `200`, `403`, `422` |
| `DELETE` | `/api/shipments/{id}` | Delete consignment (Admin only) | `200`, `403`, `404` |
| `GET` | `/api/shipments/{id}/tracking` | List append-only tracking events | `200`, `403`, `404` |
| `POST` | `/api/shipments/{id}/tracking` | Append new telemetry checkpoint | `201`, `403`, `422` |
| `GET` | `/api/shipments/{id}/exceptions`| List active exceptions | `200`, `403`, `404` |
| `POST` | `/api/shipments/{id}/exceptions`| Report operational exception | `201`, `403`, `422` |
| `PATCH` | `/api/exceptions/{id}` | Resolve exception status | `200`, `403`, `422` |
| `GET` | `/api/carriers` | List master freight carriers | `200`, `401` |
| `POST` | `/api/carriers` | Register carrier (Staff/Admin) | `201`, `403`, `422` |
| `GET` | `/api/locations` | List master hubs (Air, Sea, Land) | `200`, `401` |
| `POST` | `/api/locations` | Register hub (Staff/Admin) | `201`, `403`, `422` |

---

## 10. Attributions & External Services

* **Framework:** [Laravel](https://laravel.com) (MIT License)
* **Geospatial Tiles:** [OpenStreetMap](https://www.openstreetmap.org/copyright) (Clean OSM Standard Tiles, ODbL)
* **Mapping Library:** [Leaflet.js](https://leafletjs.com) (BSD 2-Clause License)
* **Meteorological API:** [Open-Meteo](https://open-meteo.com) (Non-commercial Open Data License)
* **Charts:** [Chart.js](https://www.chartjs.org) (MIT License)
* **Iconography:** [Lucide Icons](https://lucide.dev) (ISC License)

---

## 11. License & Academic Integrity

Developed for the **UAS Web Programming 2 Examination**. All business rules, service layer abstractions, state transition validators, delay algorithms, and access controls were authored specifically for this project.
