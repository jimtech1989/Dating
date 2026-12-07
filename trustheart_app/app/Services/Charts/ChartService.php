<?php

namespace App\Services\Charts;

use Illuminate\Support\Facades\DB;

/**
 * Chart data helpers (F-CHART-001…080): every admin chart is DB-driven with
 * date/country/currency/tenant filters and CSV export. Pure aggregation —
 * deterministic SQL, no AI.
 */
class ChartService
{
    /**
     * Histogram buckets for a date column.
     *
     * @return list<array{label: string, value: float}>
     */
    public function histogram(string $table, string $column, string $from, string $to, string $grain = 'day', array $filters = []): array
    {
        $format = match ($grain) {
            'month' => '%Y-%m',
            'week' => '%x-W%v',
            default => '%Y-%m-%d',
        };

        return DB::table($table)
            ->selectRaw("DATE_FORMAT({$column}, '{$format}') as bucket, COUNT(*) as value")
            ->whereBetween($column, [$from, $to])
            ->tap(fn ($q) => $this->applyFilters($q, $filters))
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get()
            ->map(fn ($row) => ['label' => $row->bucket, 'value' => (float) $row->value])
            ->all();
    }

    /**
     * Pie/donut distribution by a dimension column.
     *
     * @return list<array{label: string, value: float}>
     */
    public function distribution(string $table, string $dimension, string $from, string $to, string $dateColumn = 'created_at', array $filters = [], int $limit = 12): array
    {
        return DB::table($table)
            ->selectRaw("COALESCE({$dimension}, 'unknown') as label, COUNT(*) as value")
            ->whereBetween($dateColumn, [$from, $to])
            ->tap(fn ($q) => $this->applyFilters($q, $filters))
            ->groupBy($dimension)
            ->orderByDesc('value')
            ->limit($limit)
            ->get()
            ->map(fn ($row) => ['label' => $row->label, 'value' => (float) $row->value])
            ->all();
    }

    /** Sum metric over time (revenue, cost). */
    public function sumOverTime(string $table, string $amountColumn, string $from, string $to, string $grain = 'day', array $filters = []): array
    {
        $format = match ($grain) {
            'month' => '%Y-%m',
            default => '%Y-%m-%d',
        };

        return DB::table($table)
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as bucket, SUM({$amountColumn}) as value")
            ->whereBetween('created_at', [$from, $to])
            ->tap(fn ($q) => $this->applyFilters($q, $filters))
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get()
            ->map(fn ($row) => ['label' => $row->bucket, 'value' => (float) $row->value])
            ->all();
    }

    /** CSV export of any chart series (F-CHART export requirement). */
    public function toCsv(array $series): string
    {
        $lines = ['label,value'];
        foreach ($series as $point) {
            $lines[] = $point['label'].','.$point['value'];
        }

        return implode("\n", $lines);
    }

    /** @param  array<string, mixed>  $filters */
    protected function applyFilters($query, array $filters): void
    {
        foreach ($filters as $column => $value) {
            if ($value !== null && $value !== '') {
                $query->where($column, $value);
            }
        }
    }
}
