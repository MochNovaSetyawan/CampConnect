<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'default' => 1,
                'xl' => 12,
            ])
            ->components([
                Section::make('Informasi acara')
                    ->description('Informasi ini tampil pada halaman publik acara.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul acara')
                            ->required()
                            ->maxLength(180)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(180)
                            ->helperText('Gunakan huruf kecil dan tanda hubung, contoh: seminar-teknologi-2026'),
                        Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'Seminar' => 'Seminar',
                                'Workshop' => 'Workshop',
                                'Pelatihan' => 'Pelatihan',
                            ])
                            ->required()
                            ->native(false),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(5)
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpan([
                        'default' => 'full',
                        'xl' => 8,
                    ]),
                Section::make('Sampul & publikasi')
                    ->description('Atur tampilan utama dan status acara.')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Sampul acara')
                            ->image()
                            ->imageEditor()
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeMode('cover')
                            ->imageResizeTargetWidth('1600')
                            ->imageResizeTargetHeight('900')
                            ->disk('public')
                            ->directory('events')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->helperText('JPG, PNG, atau WebP maksimal 5 MB. Rasio 16:9.')
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Publikasikan acara')
                            ->helperText('Acara langsung tampil di halaman depan.')
                            ->default(true)
                            ->columnSpanFull(),
                    ])
                    ->columnSpan([
                        'default' => 'full',
                        'xl' => 4,
                    ]),
                Section::make('Jadwal, lokasi & kapasitas')
                    ->description('Lengkapi waktu pelaksanaan, tempat, biaya, dan kuota peserta.')
                    ->schema([
                        DateTimePicker::make('event_date')
                            ->label('Tanggal & waktu acara')
                            ->seconds(false)
                            ->required(),
                        DateTimePicker::make('registration_deadline')
                            ->label('Batas pendaftaran')
                            ->seconds(false),
                        TextInput::make('location')
                            ->label('Lokasi')
                            ->required()
                            ->maxLength(180)
                            ->columnSpanFull(),
                        TextInput::make('registration_fee')
                            ->label('Biaya pendaftaran')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        TextInput::make('quota')
                            ->label('Kuota peserta')
                            ->numeric()
                            ->minValue(1)
                            ->default(100)
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
