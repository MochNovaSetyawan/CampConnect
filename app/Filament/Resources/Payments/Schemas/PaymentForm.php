<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Enums\PaymentStatus;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data pembayaran')
                    ->schema([
                        Select::make('participant_id')
                            ->label('Peserta')
                            ->relationship('participant', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('payment_status')
                            ->label('Status')
                            ->options(PaymentStatus::class)
                            ->required()
                            ->native(false),
                        FileUpload::make('proof_file')
                            ->label('Bukti pembayaran')
                            ->disk('public')
                            ->directory('payments/admin')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'application/pdf'])
                            ->maxSize(5120)
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                        Textarea::make('admin_notes')
                            ->label('Catatan admin')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
