<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case New = 'new';
    case AwaitingPartner = 'awaiting_partner';
    case RoutingExhausted = 'routing_exhausted';
    case Accepted = 'accepted';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Pesanan Baru',
            self::AwaitingPartner => 'Menunggu Respons Mitra',
            self::RoutingExhausted => 'Kandidat Habis',
            self::Accepted => 'Diterima Mitra',
            self::InProgress => 'Sedang Dikerjakan',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::New => 'neutral',
            self::AwaitingPartner => 'info',
            self::RoutingExhausted => 'warning',
            self::Accepted, self::InProgress => 'accent',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    public function isContactUnmasked(): bool
    {
        return in_array($this, [self::Accepted, self::InProgress], true);
    }

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::New => in_array($next, [self::AwaitingPartner, self::Cancelled], true),
            self::AwaitingPartner => in_array($next, [self::AwaitingPartner, self::Accepted, self::RoutingExhausted, self::Cancelled], true),
            self::RoutingExhausted => in_array($next, [self::AwaitingPartner, self::Cancelled], true),
            self::Accepted => in_array($next, [self::InProgress, self::Cancelled], true),
            self::InProgress => in_array($next, [self::Completed, self::Cancelled], true),
            self::Completed, self::Cancelled => false,
        };
    }
}
