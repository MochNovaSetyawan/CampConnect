<?php

namespace App\Filament\Resources\Participants\Tables;

use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Size;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ParticipantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('registered_at', 'desc')
            ->searchPlaceholder('Cari nama, email, atau kode peserta...')
            ->columns([
                TextColumn::make('registration_code')
                    ->label('Kode')
                    ->badge()
                    ->copyable()
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Peserta')
                    ->description(fn ($record): string => $record->email)
                    ->searchable(['name', 'email'])
                    ->sortable(),
                TextColumn::make('event.title')
                    ->label('Acara')
                    ->searchable()
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('institution')
                    ->label('Institusi')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('registration_status')
                    ->label('Pendaftaran')
                    ->badge(),
                TextColumn::make('payment.payment_status')
                    ->label('Pembayaran')
                    ->badge(),
                TextColumn::make('registered_at')
                    ->label('Terdaftar')
                    ->since()
                    ->dateTimeTooltip('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('event_id')
                    ->label('Acara')
                    ->relationship('event', 'title')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('registration_status')
                    ->label('Status pendaftaran')
                    ->options(RegistrationStatus::class),
                SelectFilter::make('payment_status')
                    ->label('Status pembayaran')
                    ->options(PaymentStatus::class)
                    ->query(fn ($query, array $data) => $query->when(
                        $data['value'] ?? null,
                        fn ($query, $status) => $query->whereHas(
                            'payment',
                            fn ($query) => $query->where('payment_status', $status),
                        ),
                    )),
            ])
            ->recordActions([
                ActionGroup::make([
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
