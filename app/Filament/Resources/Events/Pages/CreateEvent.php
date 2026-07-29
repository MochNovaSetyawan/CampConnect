<?php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Alignment;

class CreateEvent extends CreateRecord
{
    protected static string $resource = EventResource::class;

    public static string|Alignment $formActionsAlignment = Alignment::End;
}
