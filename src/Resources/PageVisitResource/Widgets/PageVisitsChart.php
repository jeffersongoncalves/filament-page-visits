<?php

namespace JeffersonGoncalves\Filament\PageVisits\Resources\PageVisitResource\Widgets;

use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

/**
 * The metrics page charts, drawn by ApexCharts. Each widget returns its
 * series in getData(); this class turns them into the ApexCharts options.
 */
abstract class PageVisitsChart extends ApexChartWidget
{
    protected static ?string $pollingInterval = null;

    /** ApexCharts chart type: bar, line, area or donut. */
    abstract protected function getType(): string;

    /**
     * A dataset's color is its `color`, or one color per bar/slice when it is a list.
     *
     * @return array{labels: list<string>, datasets: list<array{label?: string, data: list<int|null>, color?: string|list<string>}>}
     */
    abstract protected function getData(): array;

    protected function getChartId(): ?string
    {
        // Stable across renders, so Livewire morphs the same chart instead of a new one.
        return static::$chartId ?? 'pageVisits'.class_basename(static::class);
    }

    protected function getOptions(): array
    {
        $data = $this->getData();
        $first = $data['datasets'][0] ?? [];

        if ($this->getType() === 'donut') {
            $series = ['series' => $first['data'] ?? [], 'labels' => $data['labels']];
            $colors = $first['color'] ?? null;
        } else {
            $series = [
                'series' => array_map(fn (array $set): array => ['name' => $set['label'] ?? '', 'data' => $set['data']], $data['datasets']),
                'xaxis' => ['categories' => $data['labels'], 'tickAmount' => min(count($data['labels']), 14)],
            ];
            $colors = array_column($data['datasets'], 'color');

            // One color per bar: a single series painted bar by bar.
            if (is_array($first['color'] ?? null)) {
                $colors = $first['color'];
                $series['plotOptions'] = ['bar' => ['distributed' => true]];
                $series['legend'] = ['show' => false];
            }
        }

        return array_replace_recursive(
            [
                'chart' => ['type' => $this->getType(), 'height' => 300, 'toolbar' => ['show' => false]],
                'dataLabels' => ['enabled' => false],
                'legend' => ['position' => 'bottom'],
                'stroke' => ['curve' => 'smooth', 'width' => in_array($this->getType(), ['line', 'area'], true) ? 2 : 0],
                'yaxis' => ['decimalsInFloat' => 0],
            ],
            $series,
            $colors ? ['colors' => $colors] : [],
        );
    }
}
