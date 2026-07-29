<?php

namespace App\Filament\Resources\Participants\Pages;

use App\Enums\PaymentStatus;
use App\Filament\Resources\Participants\ParticipantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateParticipant extends CreateRecord
{
    protected static string $resource = ParticipantResource::class;

    protected function afterCreate(): void
    {
        $this->record->payment()->firstOrCreate([], [
            'payment_status' => PaymentStatus::NotUploaded,
        ]);
    }
}
