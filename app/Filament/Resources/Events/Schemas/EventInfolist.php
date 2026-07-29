<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan acara')
                    ->schema([
                        ImageEntry::make('image_path')
                            ->label('Gambar acara')
                            ->disk('public')
                            ->defaultImageUrl(asset('images/event-default.png'))
                            ->imageWidth('100%')
                            ->imageHeight('20rem')
                            ->extraImgAttributes([
                                'class' => 'rounded-xl object-cover',
                            ])
                            ->columnSpanFull(),
                        TextEntry::make('title')->label('Judul')->columnSpanFull(),
                        TextEntry::make('category')->label('Kategori')->badge(),
                        IconEntry::make('is_published')->label('Dipublikasikan')->boolean(),
                        TextEntry::make('event_date')
                            ->label('Jadwal')
                            ->dateTime('d M Y, H:i'),
                        TextEntry::make('registration_deadline')
                            ->label('Batas daftar')
                            ->dateTime('d M Y, H:i')
                            ->placeholder('Tidak dibatasi'),
                        TextEntry::make('location')->label('Lokasi')->columnSpanFull(),
                        TextEntry::make('registration_fee')
                            ->label('Biaya')
                            ->money('IDR', locale: 'id'),
                        TextEntry::make('quota')->label('Kuota')->suffix(' peserta'),
                        TextEntry::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
