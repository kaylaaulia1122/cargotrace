# CargoTrace — Global Multimodal Shipment Visibility & Tracking Platform

[![Laravel 11/12](https://img.shields.io/badge/Laravel-11%2F12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![OpenStreetMap](https://img.shields.io/badge/Maps-OpenStreetMap%20(Leaflet)-7EBC6F?style=for-the-badge&logo=openstreetmap&logoColor=white)](https://www.openstreetmap.org)
[![Multi-Currency](https://img.shields.io/badge/Multi--Currency-200%2B%20Rates%20(Frankfurter)-F59E0B?style=for-the-badge)](https://api.frankfurter.dev)
[![Automated Tests](https://img.shields.io/badge/Automated%20Tests-28%20Passing-10B981?style=for-the-badge&logo=checkmarx&logoColor=white)](#9-automated-test-suite)
[![Docker Ready](https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white)](#7-installation--local-setup)

> **UAS Final Project Portfolio — Web Programming 2**  
> **Live Deployment:** [http://cargotrace.infy.click](http://cargotrace.infy.click)  
> Built as a software engineering portfolio demonstrating Domain-Driven Service Layer Architecture, Multimodal Logistics Visibility (Air, Sea, Land), Append-Only Tracking Event Sinks, Deterministic ETA & Delay Classification, Role-Based Access Control (RBAC), and Multi-API Integration.

---

## 1. Problem & Solution Overview

### The Problem
* **Fragmented Visibility:** Freight consignments moving across air, maritime, and overland corridors frequently suffer from siloed telemetry and disjointed tracking systems.
* **Lack of Predictive Delay Detection:** Consignees and customers are left uninformed regarding ETA slippages, weather rerouting, port congestion, and customs inspections.
* **Auditability & Traceability:** Traditional CRUD systems overwrite previous checkpoints, destroying the historical chain of custody and event provenance.

### The CargoTrace Solution
* **Unified Multimodal Orchestration:** Positions and monitors consignments across three distinct freight corridors:
  * **Air Corridor (`AIR`):** International & domestic airport hubs (Bandara) — Standard valuation rate `$8.50/kg`.
  * **Sea Corridor (`SEA`):** Deepwater cargo container ports (Pelabuhan) — Standard valuation rate `$1.50/kg`.
  * **Land Corridor (`LAND`):** Inland intermodal dry ports and cargo terminals (Cargo Darat) — Standard valuation rate `$3.00/kg`.
* **Strict State Machine Lifecycle:** Enforces validated status progression (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`). Terminal status `DELIVERED` is immutable and cannot be reverted.
* **Append-Only Chronological Tracking Sink:** Checkpoints are never overwritten; each event logs geospatial coordinates, timestamp, actor, and narrative audit notes.
* **Deterministic Delay Severity Engine:** Compares dynamic Estimated Arrival (`ETA`) against contractual Expected Arrival to classify delay impact (`NONE`, `LOW`: 0–6h, `MEDIUM`: >6–24h, `HIGH`: >24h) with configurable group scenario thresholds.
* **OpenStreetMap + Open-Meteo Weather API + Frankfurter Currency API:** Clean geospatial rendering of origin, destination, and waypoints (with Fullscreen / Theater View expansion), live ambient atmospheric conditions via resilient Laravel HTTP Client (5s timeout + fallback), and real-time conversion across 200+ world currencies.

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
   │  │    WeatherService     │   │     CurrencyService      │  │
   │  ├───────────────────────┤   ├──────────────────────────┤  │
   │  │  NotificationService  │   │      AuditLog model      │  │
   │  └───────────────────────┘   └──────────────────────────┘  │
   └───────────────┬─────────────────────────────┬──────────────┘
                   │                             │
                   ▼                             ▼
   ┌──────────────────────────────┐ ┌───────────────────────────┐
   │   Eloquent ORM / MySQL 8     │ │ External APIs             │
   │   - shipments, locations     │ │ - Open-Meteo Weather API  │
   │   - tracking_events (append) │ │ - Frankfurter Rates API   │
   │   - shipment_exceptions      │ │ - OpenStreetMap Tiles     │
   └──────────────────────────────┘ └───────────────────────────┘
```

* **Backend:** PHP 8.2+ / 8.3+, Laravel 11.57 (Service Layer Architecture + Policy Authorization).
* **Database:** MySQL 8.0 (Indexed Foreign Keys, Soft Deletes on `shipments`, Append-Only `tracking_events`).
* **Geospatial Mapping:** Leaflet.js + OpenStreetMap standard tiles with Fullscreen Theater View.
* **Analytics & UI:** Tailwind CSS, Bootstrap Icons, Chart.js, Lottie Web (`lottie.min.js`).
* **External Integrations:** Open-Meteo Meteorological API & Frankfurter Global Currency API (`https://api.frankfurter.dev/v2/rates?base=USD`) via Laravel HTTP Client with timeout & cache failover.

---

## 3. Entity-Relationship Diagram (ERD) & Data Dictionary

### Physical Database Schema (`cargotrace_db`)

![CargoTrace Database ERD](docs/erd-cargotrace.jpg)

### Logical Relational Diagram (Mermaid)

```mermaid
erDiagram
    users ||--o{ shipments : "owns (customer_id) / creates (created_by)"
    users ||--o{ tracking_events : "records (created_by)"
    users ||--o{ shipment_exceptions : "reports / resolves"
    users ||--o{ notifications : "receives (user_id)"
    users ||--o{ audit_logs : "triggers (user_id)"
    carriers ||--o{ shipments : "transports (carrier_id)"
    locations ||--o{ shipments : "origin (origin_location_id)"
    locations ||--o{ shipments : "destination (destination_location_id)"
    locations ||--o{ tracking_events : "checkpoint hub (location_id)"
    shipments ||--o{ shipment_items : "contains (hasMany)"
    shipments ||--o{ tracking_events : "chronological history (hasMany)"
    shipments ||--o{ shipment_exceptions : "operational issues (hasMany)"
    shipments ||--o{ notifications : "triggers alerts (hasMany)"
    tracking_events ||--o{ shipment_exceptions : "linked event (optional)"
```

### Data Dictionary & Cardinality Rationale

| Table | Primary Key | Key Relationships (Cardinality) | Purpose & Design Decision |
| :--- | :--- | :--- | :--- |
| `users` | `id` | `hasMany` `shipments`, `notifications`, `audit_logs` | Stores accounts and RBAC roles (`admin`, `staff`, `customer`) with bcrypt-hashed passwords. |
| `carriers` | `id` | `hasMany` `shipments` | Master freight operators across `AIR`, `SEA`, and `LAND` modes; defines per-kg freight valuation rates. |
| `locations` | `id` | `hasMany` `shipments` (origin/destination), `tracking_events` | Master airport, seaport, and dry-port coordinates (`latitude`, `longitude`, `timezone`). |
| `shipments` | `id` | `belongsTo` `user`, `carrier`, `origin`, `destination`; `hasMany` `items`, `trackingEvents`, `exceptions` | Core consignment table (`tracking_number` unique `CT-YYYYMM-XXXXXX`), lifecycle status, ETA/delay flags, and soft deletes. |
| `shipment_items` | `id` | `belongsTo` `shipment` | Customs manifest line items (`description`, `quantity`, `weight_kg`, `package_type`, `hs_code`, `value_amount`). |
| `tracking_events` | `id` | `belongsTo` `shipment`, `location`, `creator` | **Immutable append-only** chronological history; `hasMany` preserves full audit trail instead of overwriting previous states. |
| `shipment_exceptions` | `id` | `belongsTo` `shipment`, `trackingEvent`, `reporter`, `resolver` | Incident records (`CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`) with severity (`LOW`–`CRITICAL`) and resolution lifecycle (`OPEN`, `INVESTIGATING`, `RESOLVED`). |
| `notifications` | `id` | `belongsTo` `user`, `shipment` | Role-scoped in-app notifications (`title`, `message`, `type`, `is_read`, `read_at`, `link_url`). |
| `audit_logs` | `id` | `belongsTo` `user` | Security & governance log capturing actor, action, entity, `old_values`, `new_values`, IP, and user agent. |

---

## 4. Multimodal Network Master Hubs (Bandara, Pelabuhan, Cargo Darat)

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

## 5. User Roles & Security Access Matrix

All authorization rules are enforced server-side via `EnsureUserHasRole` middleware, `Shipment::scopeForUser()`, and `ShipmentPolicy`:

| Feature / Resource | Administrator (`admin`) | Logistics Staff (`staff`) | Shipper Client (`customer`) |
| :--- | :---: | :---: | :---: |
| **Access Own Shipments** | Full | Full | Allowed (Scoped to `customer_id`) |
| **Access Other Customers' Shipments** | Full | Full | **403 Forbidden** (Server-side Policy) |
| **Create & Update Shipments** | Allowed | Allowed | **403 Forbidden** |
| **Delete Shipments** | Allowed | **403 Forbidden** | **403 Forbidden** |
| **Append Tracking Checkpoints & Radar Ping** | Allowed | Allowed | **403 Forbidden** |
| **Report & Resolve Exceptions** | Allowed | Allowed | Read-only for own shipments |
| **Manage Hubs & Locations** | Full CRUD | Read-Only (Web) | **403 Forbidden** |
| **Manage Carriers** | Full CRUD | Read-Only (Web) | **403 Forbidden** |
| **User Role Assignment (RBAC)** | Full CRUD | **403 Forbidden** | **403 Forbidden** |
| **System Audit Trail Log** | Allowed | **403 Forbidden** | **403 Forbidden** |

---

## 6. Demonstration Accounts

All seeded demonstration accounts share the password: `password`

* **Administrator:**
  * Email: `admin@cargotrace.com`
  * Role: `admin` (Full system governance, master hubs/carriers, user roles, audit logs)
* **Logistics Operator:**
  * Email: `staff@cargotrace.com`
  * Role: `staff` (Operational control, shipment creation, tracking events, radar ping, exception management)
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

## 7. Installation & Local Setup

### Prerequisites
* PHP 8.2+ with `pdo_mysql`, `curl`, `mbstring`, `openssl`, `gd`
* Composer 2+
* MySQL 8.0+ (or SQLite for quick testing)

### Setup Instructions
```bash
# 1. Clone repository & enter workspace
git clone https://github.com/kaylaaulia1122/cargotrace.git
cd cargotrace

# 2. Install PHP Composer dependencies
composer install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Configure MySQL database in .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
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
Docker setup is also included via `Dockerfile`, `docker-compose.yml`, and CI pipeline `.github/workflows/ci.yml`.

---

## 8. Key & Advanced Features

1. **Multi-Currency Valuation Engine (`CurrencyService`):** Dynamically pulls 200+ live global exchange rates from the Frankfurter API (`https://api.frankfurter.dev/v2/rates?base=USD`) with 12-hour caching and offline fallback rates.
2. **Automatic Weight & Carrier Valuation Sync:** Creating a shipment automatically syncs `total_weight_kg` to the first Customs Manifest item and calculates default USD valuation based on carrier transport mode (`AIR`: `$8.50/kg`, `LAND`: `$3.00/kg`, `SEA`: `$1.50/kg`), while allowing manual overrides.
3. **Digital Printable Consignment Documents (`GET /shipments/{id}/waybill`):** Mode-specific Air Waybill (e-AWB), Ocean Bill of Lading (B/L), and Overland Surat Jalan with base USD and converted currency totals.
4. **Simulated IoT GPS Radar Ping (`POST /shipments/{id}/simulate-ping`):** Advances cargo coordinates along the route corridor, appends an immutable `TELEMETRY_RADAR_PING` event, and fetches updated Open-Meteo ambient weather conditions.
5. **Role-Based Notification Center (`/notifications`):** In-app notification bell & dropdown dispatching targeted operational alerts to Admin, Staff, and owning Customers.
6. **Fullscreen Map Inspection ("Perluas Peta"):** Interactive Leaflet OpenStreetMap views on Dashboard, Shipment Detail, Hubs Directory, and Public Tracking support theater-view expansion (`Escape` to close).

---

## 9. Automated Test Suite

CargoTrace includes **28 automated Feature & Unit tests (85 assertions)** verifying lifecycle rules, authorization boundaries, ETA calculations, and API endpoints:

```bash
php artisan test
```

### Test Coverage Highlights:
1. `CustomerAuthorizationTest`: Verifies tenant isolation on both Web and API (HTTP **403 Forbidden** for unauthorized access).
2. `EtaDelayCalculationTest`: Tests deterministic ETA delay evaluation (`NONE`, `LOW` 0–6h, `MEDIUM` >6–24h, `HIGH` >24h) and persistence.
3. `ShipmentLifecycleTest`: Validates sequential state transitions and blocks invalid transitions or reverting from `DELIVERED`.
4. `MultimodalAndRoleManagementTest`: Verifies Admin CRUD for hubs/carriers/users and **403 Forbidden** enforcement for non-admins.
5. `AdvancedFeaturesTest`: Tests `CurrencyService`, `/api/currencies`, printable waybills, radar ping simulation, configurable delay thresholds, automatic weight/carrier valuation calculation, and directory filters/sorting.

---

## 10. REST API Reference & Postman Collection

* **Postman Collection:** Import [`docs/CargoTrace_Postman_Collection.json`](docs/CargoTrace_Postman_Collection.json) into Postman and set `base_url` + bearer `token`.
* **Authentication:** Powered by **Laravel Sanctum** (`Authorization: Bearer <token>`).

| Method | Endpoint | Description | Access | Status Codes |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Register new customer account | Public | `201`, `422` |
| `POST` | `/api/login` | Authenticate and issue Sanctum token | Public | `200`, `401`, `422` |
| `POST` | `/api/logout` | Revoke current user token | Auth | `200`, `401` |
| `GET` | `/api/user` | Retrieve authenticated profile | Auth | `200`, `401` |
| `GET` | `/api/currencies` | List supported currencies & active rate | Public | `200` |
| `GET` | `/api/shipments` | List shipments (paginated, scoped by role) | Auth | `200`, `401` |
| `POST` | `/api/shipments` | Create consignment | Staff / Admin | `201`, `403`, `422` |
| `GET` | `/api/shipments/{id}` | Show consignment details | Owner / Staff / Admin | `200`, `403`, `404` |
| `PUT/PATCH` | `/api/shipments/{id}` | Update consignment | Staff / Admin | `200`, `403`, `404`, `422` |
| `DELETE` | `/api/shipments/{id}` | Delete consignment | Admin Only | `200`, `403`, `404` |
| `GET` | `/api/shipments/{id}/tracking` | List append-only tracking events | Owner / Staff / Admin | `200`, `403`, `404` |
| `POST` | `/api/shipments/{id}/tracking` | Append new telemetry checkpoint | Staff / Admin | `201`, `403`, `422` |
| `GET` | `/api/shipments/{id}/exceptions` | List shipment exceptions | Owner / Staff / Admin | `200`, `403`, `404` |
| `POST` | `/api/shipments/{id}/exceptions` | Report operational exception | Staff / Admin | `201`, `403`, `422` |
| `PATCH` | `/api/exceptions/{id}` | Resolve or update exception status | Staff / Admin | `200`, `403`, `422` |
| `GET` | `/api/carriers` | List master freight carriers | Auth | `200`, `401` |
| `POST` | `/api/carriers` | Register carrier | Admin Only | `201`, `403`, `422` |
| `GET` | `/api/locations` | List master hubs (Air, Sea, Land) | Auth | `200`, `401` |
| `POST` | `/api/locations` | Register hub | Admin Only | `201`, `403`, `422` |

---

## 11. Known Limitations & Future Work

* **Simulated Telemetry & Weather Non-Prediction:** GPS radar pings and synthetic coordinates simulate physical movement for demonstration; Open-Meteo ambient weather data provides situational awareness rather than predictive ML delay modeling.
* **Shared Hosting Cron Constraints:** When deployed on free shared hosting (InfinityFree), currency rate refreshes and weather lookups execute on-demand with local caching instead of background queue workers.
* **Future Enhancements:** Real-time AIS/ADS-B webhook integration, WhatsApp/SMTP production mail gateway alerts, and Excel (`.xlsx`) manifest exports.

---

## 12. Attributions & External Services

* **Backend Framework:** [Laravel](https://laravel.com) (MIT License)
* **Styling & Iconography:** [Tailwind CSS](https://tailwindcss.com) (MIT License), [Bootstrap Icons](https://icons.getbootstrap.com) (MIT License), [Lucide Icons](https://lucide.dev) (ISC License)
* **Mapping & Geospatial Tiles:** [Leaflet.js](https://leafletjs.com) (BSD 2-Clause License) & [OpenStreetMap](https://www.openstreetmap.org/copyright) (ODbL)
* **Meteorological Telemetry:** [Open-Meteo Weather API](https://open-meteo.com) (Open Data)
* **Foreign Exchange Rates:** [Frankfurter Currency API](https://www.frankfurter.app) (European Central Bank Open Data)
* **Charts & Motion:** [Chart.js](https://www.chartjs.org) (MIT License) & [Lottie Web](https://github.com/airbnb/lottie-web) (MIT License)

---

## 13. License & Academic Integrity

Developed for the **UAS Web Programming 2 Examination** (Program Studi Sistem Informasi, Universitas Malikussaleh). All business rules, service layer abstractions, state transition validators, delay algorithms, and access controls were authored specifically for this project.
