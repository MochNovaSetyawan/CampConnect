<?php

namespace App\Filament\Resources\Participants\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ParticipantInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas peserta')
                    ->schema([
                        TextEntry::make('registration_code')
                            ->label('Kode pendaftaran')
                            ->copyable()
                            ->badge(),
                        TextEntry::make('registration_status')
                            ->label('Status')
                            ->badge(),
                        TextEntry::make('name')->label('Nama'),
                        TextEntry::make('email')->label('Email')->copyable(),
                        TextEntry::make('phone')->label('Nomor HP')->copyable(),
                        TextEntry::make('institution')->label('Institusi'),
                        TextEntry::make('event.title')
                            ->label('Acara')
                            ->columnSpanFull(),
                        TextEntry::make('registered_at')
                            ->label('Terdaftar pada')
                            ->dateTime('d M Y, H:i'),
                        TextEntry::make('payment.payment_status')
                            ->label('Status pembayaran')
                            ->badge(),
                    ])
                    ->columns(2),
            ]);
    }
}
