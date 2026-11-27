<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Booking = 'Booking';
    case DiWorkshop = 'Di Workshop';
    case ApprovalBiaya = 'Approval Biaya';
    case Paid = 'Paid';
    case Reparasi = 'Reparasi';
    case Selesai = 'Selesai';
    case Diserahkan = 'Diserahkan';
    case Closed = 'Closed';
    case Dibatalkan = 'Dibatalkan';

    /**
     * Get the numeric step (1-7, 0 for cancelled) for progress UI.
     */
    public function step(): int
    {
        return match ($this) {
            self::Booking => 1,
            self::DiWorkshop => 2,
            self::ApprovalBiaya => 3,
            self::Paid => 4,
            self::Reparasi => 5,
            self::Selesai => 6,
            self::Diserahkan, self::Closed => 7,
            self::Dibatalkan => 0,
        };
    }

    /**
     * Check whether transitioning to the target status is permitted by the workflow.
     */
    public function canTransitionTo(self $target): bool
    {
        if ($this === $target) {
            return true;
        }

        return match ($this) {
            self::Booking => in_array($target, [self::DiWorkshop, self::ApprovalBiaya, self::Reparasi, self::Dibatalkan], true),
            self::DiWorkshop => in_array($target, [self::ApprovalBiaya, self::Reparasi, self::Dibatalkan], true),
            self::ApprovalBiaya => in_array($target, [self::Paid, self::Reparasi, self::Dibatalkan], true),
            self::Paid => in_array($target, [self::Reparasi, self::Selesai], true),
            self::Reparasi => in_array($target, [self::Selesai], true),
            self::Selesai => in_array($target, [self::Diserahkan, self::Closed], true),
            self::Diserahkan => in_array($target, [self::Closed], true),
            self::Closed, self::Dibatalkan => false,
        };
    }
}
