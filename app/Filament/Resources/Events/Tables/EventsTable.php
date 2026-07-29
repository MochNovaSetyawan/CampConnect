<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Size;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\RecordActionsPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('event_date')
            ->searchPlaceholder('Cari judul atau lokasi acara...')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Gambar')
                    ->disk('public')
                    ->defaultImageUrl(asset('images/event-default.png'))
                    ->imageWidth(84)
                    ->imageHeight(56)
                    ->extraImgAttributes([
                        'class' => 'rounded-lg object-cover',
                    ]),
                TextColumn::make('title')
                    ->label('Acara')
                    ->description(fn ($record): string => $record->location)
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge(),
                TextColumn::make('event_date')
                    ->label('Jadwal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('participants_count')
                    ->label('Peserta')
                    ->counts('participants')
                    ->suffix(fn ($record): string => ' / '.$record->quota)
                    ->alignCenter(),
                TextColumn::make('registration_fee')
                    ->label('Biaya')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label('Publik'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'Seminar' => 'Seminar',
                        'Workshop' => 'Workshop',
                        'Pelatihan' => 'Pelatihan',
                    ]),
                TernaryFilter::make('is_published')
                    ->label('Status publikasi'),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('openPublic')
                        ->label('Lihat detail')
                        ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                        ->url(fn ($record): string => route('seminars.show', $record))
                        ->openUrlInNewTab(),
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
