<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AssignmentStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderAssignment;

class ContactMaskingService
{
    public function canViewFullCustomerContact(Order $order, OrderAssignment $assignment): bool
    {
        return in_array($assignment->status, [AssignmentStatus::Accepted, AssignmentStatus::Completed], true)
            && in_array($order->status, [OrderStatus::Accepted, OrderStatus::InProgress, OrderStatus::Completed], true);
    }

    public function maskPhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
        if (str_starts_with($digits, '62')) {
            $digits = '0'.substr($digits, 2);
        }

        $len = strlen($digits);
        if ($len <= 6) {
            return str_repeat('*', $len);
        }

        $prefix = substr($digits, 0, 4);
        $suffix = substr($digits, -4);

        return "{$prefix}-****-{$suffix}";
    }

    public function maskName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        if ($parts === [] || $parts[0] === '') {
            return 'Pelanggan';
        }

        if (count($parts) === 1) {
            return $parts[0];
        }

        $initial = mb_strtoupper(mb_substr($parts[1], 0, 1));

        return "{$parts[0]} {$initial}.";
    }

    /**
     * Menghasilkan representasi kontak pelanggan aman untuk ditampilkan ke mitra.
     * Sebelum status accepted, nomor telepon & address_detail TIDAK pernah dikirim.
     *
     * @return array{is_unmasked: bool, name: string, phone: string, address_detail: ?string, address_landmark: ?string}
     */
    public function customerViewForAssignment(Order $order, OrderAssignment $assignment): array
    {
        if ($this->canViewFullCustomerContact($order, $assignment)) {
            $phone = (string) $order->customer_phone;
            if (str_starts_with($phone, '62')) {
                $phone = '0'.substr($phone, 2);
            }

            return [
                'is_unmasked' => true,
                'name' => (string) $order->customer_name,
                'phone' => $phone,
                'address_detail' => (string) $order->address_detail,
                'address_landmark' => $order->address_landmark,
            ];
        }

        return [
            'is_unmasked' => false,
            'name' => $this->maskName((string) $order->customer_name),
            'phone' => $this->maskPhone((string) $order->customer_phone),
            'address_detail' => null,
            'address_landmark' => $order->address_landmark,
        ];
    }
}
