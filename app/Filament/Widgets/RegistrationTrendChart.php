<?php

namespace App\Filament\Widgets;

use App\Models\Participant;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class RegistrationTrendChart extends ChartWidget
{
    protected ?string $heading = 'Tren pendaftaran 7 hari';

    protected ?string $description = 'Jumlah peserta baru per hari.';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '340px';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $period = collect(CarbonPeriod::create(now()->subDays(6)->startOfDay(), now()->startOfDay()));
        $counts = Participant::query()
            ->whereBetween('registered_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->selectRaw('DATE(registered_at) as registration_date, COUNT(*) as total')
            ->groupBy('registration_date')
            ->pluck('total', 'registration_date');

        return [
            'datasets' => [
                [
                    'label' => 'Pendaftar',
                    'data' => $period
                        ->map(fn ($date): int => (int) ($counts[$date->format('Y-m-d')] ?? 0))
                        ->all(),
                    'borderColor' => '#0f766e',
                    'backgroundColor' => 'rgba(20, 184, 166, 0.12)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $period
                ->map(fn ($date): string => $date->translatedFormat('D, d M'))
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
