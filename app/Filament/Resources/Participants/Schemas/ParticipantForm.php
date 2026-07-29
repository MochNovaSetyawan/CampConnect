<?php

namespace App\Filament\Resources\Participants\Schemas;

use App\Enums\RegistrationStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ParticipantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data peserta')
                    ->schema([
                        Select::make('event_id')
                            ->label('Acara')
                            ->relationship('event', 'title')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('registration_code')
                            ->label('Kode pendaftaran')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20),
                        Select::make('registration_status')
                            ->label('Status pendaftaran')
                            ->options(RegistrationStatus::class)
                            ->required()
                            ->native(false),
                        TextInput::make('name')
                            ->label('Nama lengkap')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(160),
                        TextInput::make('phone')
                            ->label('Nomor HP')
                            ->tel()
                            ->required()
                            ->maxLength(30),
                        TextInput::make('institution')
                            ->label('Institusi')
                            ->required()
                            ->maxLength(160),
                        DateTimePicker::make('registered_at')
                            ->label('Waktu mendaftar')
                            ->seconds(false)
                            ->default(now())
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
