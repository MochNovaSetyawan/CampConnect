<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Payment;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class PaymentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Verifikasi pembayaran')
                    ->schema([
                        TextEntry::make('participant.name')->label('Peserta'),
                        TextEntry::make('participant.registration_code')
                            ->label('Kode')
                            ->copyable()
                            ->badge(),
                        TextEntry::make('participant.event.title')
                            ->label('Acara')
                            ->columnSpanFull(),
                        TextEntry::make('payment_status')
                            ->label('Status')
                            ->badge(),
                        TextEntry::make('uploaded_at')
                            ->label('Diunggah')
                            ->dateTime('d M Y, H:i')
                            ->placeholder('Belum diunggah'),
                        TextEntry::make('proof_file')
                            ->label('Bukti pembayaran')
                            ->formatStateUsing(fn (?string $state): string => $state ? 'Buka bukti pembayaran' : 'Belum ada file')
                            ->url(fn (Payment $record): ?string => $record->proof_file ? Storage::url($record->proof_file) : null)
                            ->openUrlInNewTab()
                            ->columnSpanFull(),
                        TextEntry::make('admin_notes')
                            ->label('Catatan admin')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),
                        TextEntry::make('verifier.name')
                            ->label('Diverifikasi oleh')
                            ->placeholder('Belum diverifikasi'),
                        TextEntry::make('verified_at')
                            ->label('Waktu verifikasi')
                            ->dateTime('d M Y, H:i')
                            ->placeholder('Belum diverifikasi'),
                    ])
                    ->columns(2),
            ]);
    }
}
