<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasColor, HasLabel
{
    case NotUploaded = 'not_uploaded';
    case Waiting = 'waiting';
    case Verified = 'verified';
    case Rejected = 'rejected';

    public function getLabel(): string
    {
        return match ($this) {
            self::NotUploaded => 'Belum diunggah',
            self::Waiting => 'Menunggu verifikasi',
            self::Verified => 'Terverifikasi',
            self::Rejected => 'Ditolak',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::NotUploaded => 'gray',
            self::Waiting => 'warning',
            self::Verified => 'success',
            self::Rejected => 'danger',
        };
    }
}
