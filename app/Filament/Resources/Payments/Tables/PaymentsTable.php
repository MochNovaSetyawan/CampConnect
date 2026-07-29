<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Size;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->searchPlaceholder('Cari nama atau kode peserta...')
            ->columns([
                TextColumn::make('participant.registration_code')
                    ->label('Kode')
                    ->badge()
                    ->copyable()
                    ->searchable(),
                TextColumn::make('participant.name')
                    ->label('Peserta')
                    ->description(fn (Payment $record): string => $record->participant->email)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('participant.event.title')
                    ->label('Acara')
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('proof_file')
                    ->label('Bukti')
                    ->formatStateUsing(fn (?string $state): string => $state ? 'Tersedia' : 'Belum ada')
                    ->badge()
                    ->color(fn (?string $state): string => $state ? 'info' : 'gray'),
                TextColumn::make('payment_status')
                    ->label('Status')
                    ->badge(),
                TextColumn::make('uploaded_at')
                    ->label('Diunggah')
                    ->since()
                    ->placeholder('—')
                    ->dateTimeTooltip('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Status')
                    ->options(PaymentStatus::class),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('verify')
                        ->label('Verifikasi')
                        ->icon(Heroicon::OutlinedCheckBadge)
                        ->color('success')
                        ->requiresConfirmation()
                        ->visible(fn (Payment $record): bool => filled($record->proof_file) && $record->payment_status !== PaymentStatus::Verified)
                        ->action(function (Payment $record): void {
                            $record->update([
                                'payment_status' => PaymentStatus::Verified,
                                'verified_at' => now(),
                                'verified_by' => auth()->id(),
                                'admin_notes' => null,
                            ]);
                            $record->participant->update([
                                'registration_status' => RegistrationStatus::Confirmed,
                            ]);

                            Notification::make()
                                ->title('Pembayaran berhasil diverifikasi')
                                ->success()
                                ->send();
                        }),
                    Action::make('reject')
                        ->label('Tolak')
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->visible(fn (Payment $record): bool => filled($record->proof_file) && $record->payment_status !== PaymentStatus::Rejected)
                        ->schema([
                            Textarea::make('admin_notes')
                                ->label('Alasan penolakan')
                                ->required()
                                ->rows(4),
                        ])
                        ->action(function (Payment $record, array $data): void {
                            $record->update([
                                'payment_status' => PaymentStatus::Rejected,
                                'verified_at' => null,
                                'verified_by' => auth()->id(),
                                'admin_notes' => $data['admin_notes'],
                            ]);
                            $record->participant->update([
                                'registration_status' => RegistrationStatus::Pending,
                            ]);

                            Notification::make()
                                ->title('Bukti pembayaran ditolak')
                                ->danger()
                                ->send();
                        }),
                    ViewAction::make()
                        ->label('Lihat')
                        ->icon(Heroicon::OutlinedEye),
                    EditAction::make()
                        ->label('Ubah')
                        ->icon(Heroicon::OutlinedPencilSquare),
                ])
                    ->label('Tindakan')
                    ->icon(Heroicon::OutlinedEllipsisHorizontal)
                    ->button()
                    ->outlined()
                    ->color('gray')
                    ->size(Size::ExtraSmall),
            ])
            ->recordActionsColumnLabel('Tindakan')
            ->recordActionsAlignment('end')
            ->recordActionsPosition(RecordActionsPosition::AfterColumns)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ])
                    ->size(Size::ExtraSmall),
            ]);
    }
}
