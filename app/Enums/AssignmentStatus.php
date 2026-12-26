<?php

declare(strict_types=1);

namespace App\Enums;

enum AssignmentStatus: string
{
    case Offered = 'offered';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case TimedOut = 'timed_out';
    case Cancelled = 'cancelled';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::Offered => 'Ditawarkan',
            self::Accepted => 'Diterima',
            self::Rejected => 'Ditolak',
            self::TimedOut => 'Kedaluwarsa',
            self::Cancelled => 'Dibatalkan',
            self::Completed => 'Selesai',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::Offered => 'info',
            self::Accepted => 'accent',
            self::Rejected, self::TimedOut, self::Cancelled => 'danger',
            self::Completed => 'success',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [self::Offered, self::Accepted], true);
    }
}
