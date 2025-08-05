<?php

namespace App\Models;

enum SponsorListStatus
{
    case PENDING;
    case IN_PROGRESS;
    case COMPLETED;
    case FAILED;

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::IN_PROGRESS => 'In Progress',
            self::COMPLETED => 'Completed',
            self::FAILED => 'Failed',
        };
    }
}
