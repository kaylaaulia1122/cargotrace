<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    /**
     * Create a notification for a specific user
     */
    public static function send(
        User|int $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $linkUrl = null,
        ?int $shipmentId = null
    ): ?Notification {
        $userId = $user instanceof User ? $user->id : $user;

        return Notification::create([
            'user_id' => $userId,
            'shipment_id' => $shipmentId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link_url' => $linkUrl,
            'is_read' => false,
        ]);
    }

    /**
     * Dispatch notification to all users with a specific role
     */
    public static function sendToRole(
        string $role,
        string $title,
        string $message,
        string $type = 'info',
        ?string $linkUrl = null,
        ?int $shipmentId = null
    ): Collection {
        $users = User::where('role', $role)->get();
        $notifications = collect();

        foreach ($users as $user) {
            $notifications->push(self::send($user, $title, $message, $type, $linkUrl, $shipmentId));
        }

        return $notifications;
    }

    /**
     * Notify administrators
     */
    public static function notifyAdmins(
        string $title,
        string $message,
        string $type = 'warning',
        ?string $linkUrl = null,
        ?int $shipmentId = null
    ): Collection {
        return self::sendToRole('admin', $title, $message, $type, $linkUrl, $shipmentId);
    }

    /**
     * Notify operational staff
     */
    public static function notifyStaff(
        string $title,
        string $message,
        string $type = 'info',
        ?string $linkUrl = null,
        ?int $shipmentId = null
    ): Collection {
        return self::sendToRole('staff', $title, $message, $type, $linkUrl, $shipmentId);
    }

    /**
     * Notify the shipment's customer
     */
    public static function notifyCustomer(
        Shipment $shipment,
        string $title,
        string $message,
        string $type = 'info'
    ): ?Notification {
        if (!$shipment->customer_id) {
            return null;
        }

        return self::send(
            $shipment->customer_id,
            $title,
            $message,
            $type,
            route('shipments.show', $shipment->id),
            $shipment->id
        );
    }

    /**
     * Handle shipment created event across relevant roles
     */
    public static function dispatchShipmentCreated(Shipment $shipment): void
    {
        $link = route('shipments.show', $shipment->id);

        // 1. Notify Customer
        self::send(
            $shipment->customer_id,
            "Pengiriman Didaftarkan #{$shipment->tracking_number}",
            "Konsinyasi kargo {$shipment->cargo_type} rute {$shipment->origin->code} → {$shipment->destination->code} telah terdaftar dalam sistem.",
            'info',
            $link,
            $shipment->id
        );

        // 2. Notify Operational Staff (for dispatch & pickup preparation)
        self::sendToRole(
            'staff',
            "Tugas Kargo Baru: #{$shipment->tracking_number}",
            "Jadwalkan penjemputan kargo {$shipment->cargo_type} di {$shipment->origin->name} bersama carrier {$shipment->carrier->name}.",
            'warning',
            $link,
            $shipment->id
        );

        // 3. Notify Admins (for oversight & manifest audit)
        self::sendToRole(
            'admin',
            "Registrasi Konsinyasi: #{$shipment->tracking_number}",
            "Pengiriman multimoda [{$shipment->carrier->type}] dibuat oleh pelanggan {$shipment->customer->name}. Nilai deklarasi: " . number_format($shipment->declared_value) . " {$shipment->currency}.",
            'info',
            $link,
            $shipment->id
        );
    }

    /**
     * Handle status change event across roles
     */
    public static function dispatchStatusChanged(Shipment $shipment, string $oldStatus, string $newStatus): void
    {
        $link = route('shipments.show', $shipment->id);
        $type = $newStatus === Shipment::STATUS_DELIVERED ? 'success' : 'info';

        // 1. Customer
        self::send(
            $shipment->customer_id,
            "Status Kargo Terkini: {$newStatus}",
            "Pengiriman #{$shipment->tracking_number} sekarang berstatus {$newStatus}.",
            $type,
            $link,
            $shipment->id
        );

        // 2. Staff & Admin if Delivered or In Transit
        if ($newStatus === Shipment::STATUS_DELIVERED) {
            self::sendToRole(
                'staff',
                "Kargo Berhasil Diterima: #{$shipment->tracking_number}",
                "Konsinyasi telah tiba di terminal tujuan ({$shipment->destination->code}). Surat jalan e-Waybill selesai diverifikasi.",
                'success',
                $link,
                $shipment->id
            );

            self::sendToRole(
                'admin',
                "Siklus Selesai: #{$shipment->tracking_number}",
                "Pengiriman #{$shipment->tracking_number} telah sampai tujuan dan diserahterimakan.",
                'success',
                $link,
                $shipment->id
            );
        }
    }

    /**
     * Handle shipment exception event across roles
     */
    public static function dispatchException(ShipmentException $exception): void
    {
        $shipment = $exception->shipment;
        $link = route('shipments.show', $shipment->id);

        // 1. Customer notification
        self::send(
            $shipment->customer_id,
            "Pemberitahuan Kendala: {$exception->exception_type}",
            "Terdapat insiden pada pengiriman #{$shipment->tracking_number}: {$exception->description}. Tim kami sedang melakukan penanganan.",
            'danger',
            $link,
            $shipment->id
        );

        // 2. Staff notification (Operational action required)
        self::sendToRole(
            'staff',
            "Tindakan Operasional Diperlukan: {$exception->exception_type}",
            "Insiden terdeteksi pada konsinyasi #{$shipment->tracking_number} ({$shipment->carrier->name}). Mohon segera periksa log telemetri dan lakukan mitigasi.",
            'danger',
            $link,
            $shipment->id
        );

        // 3. Admin notification (High severity alerts)
        self::sendToRole(
            'admin',
            "Eskalasi Insiden [{$exception->severity}]: {$exception->exception_type}",
            "Kendala {$exception->severity} pada rute {$shipment->origin->code} → {$shipment->destination->code} (#{$shipment->tracking_number}). Deskripsi: {$exception->description}",
            'danger',
            $link,
            $shipment->id
        );
    }
}

