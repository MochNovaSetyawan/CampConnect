<?php

namespace App\Filament\Widgets;

use App\Enums\PaymentStatus;
use App\Enums\RegistrationStatus;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Participants\ParticipantResource;
use App\Filament\Resources\Payments\PaymentResource;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Payment;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SeminarStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Acara mendatang', Event::query()->upcoming()->count())
                ->description('Agenda yang masih aktif')
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->color('primary')
                ->url(EventResource::getUrl()),
            Stat::make('Total peserta', Participant::query()->count())
                ->description(Participant::query()->where('registered_at', '>=', now()->subDays(7))->count().' pendaftar dalam 7 hari')
                ->descriptionIcon(Heroicon::OutlinedUserPlus)
                ->color('info')
                ->url(ParticipantResource::getUrl()),
            Stat::make('Menunggu verifikasi', Payment::query()->where('payment_status', PaymentStatus::Waiting)->count())
                ->description('Bukti pembayaran perlu diperiksa')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color('warning')
                ->url(PaymentResource::getUrl()),
            Stat::make('Peserta dikonfirmasi', Participant::query()->where('registration_status', RegistrationStatus::Confirmed)->count())
                ->description('Pembayaran sudah terverifikasi')
                ->descriptionIcon(Heroicon::OutlinedCheckBadge)
                ->color('success')
                ->url(ParticipantResource::getUrl()),
        ];
    }
}
