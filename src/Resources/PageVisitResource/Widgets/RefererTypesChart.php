<?php

namespace JeffersonGoncalves\Filament\PageVisits\Resources\PageVisitResource\Widgets;

use JeffersonGoncalves\LaravelPageVisits\Models\PageVisit;

class RefererTypesChart extends PageVisitsChart
{
    public function getHeading(): ?string
    {
        return __('filament-page-visits::resources/page-visit.stats.referer_types');
    }

    protected function getType(): string
    {
        return 'donut';
    }

    protected function getData(): array
    {
        $counts = PageVisit::query()
            ->selectRaw('coalesce(referer_type, ?) as referer_type, count(*) as aggregate', [
                __('filament-page-visits::resources/page-visit.stats.unknown'),
            ])
            ->groupBy('referer_type')
            ->orderByDesc('aggregate')
            ->pluck('aggregate', 'referer_type');

        return [
            'datasets' => [
                [
                    'data' => $counts->values()->all(),
                    'color' => ['#6366f1', '#22c55e', '#f59e0b', '#ef4444', '#0ea5e9'],
                ],
            ],
            'labels' => $counts->keys()->all(),
        ];
    }
}
