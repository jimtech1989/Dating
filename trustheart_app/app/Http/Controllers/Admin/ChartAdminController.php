<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Charts\ChartService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Charts hub (F-CHART-001…080): histograms + distributions with
 * date/country/currency/tenant filters and CSV export. Data is pure SQL.
 */
class ChartAdminController extends Controller
{
    public function __construct(private ChartService $charts)
    {
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);
        $grain = $request->string('grain', 'day')->toString();
        $filters = array_filter([
            'country' => $request->string('country')->toString(),
            'currency' => $request->string('currency')->toString(),
            'tenant_id' => $request->integer('tenant') ?: null,
        ]);

        $metrics = [
            'registrations' => $this->charts->histogram('users', 'created_at', $from, $to, $grain, $filters),
            'messages' => $this->charts->histogram('messages', 'created_at', $from, $to, $grain, $filters),
            'revenue' => $this->charts->sumOverTime('payment_transactions', 'amount', $from, $to, $grain, array_merge($filters, ['status' => 'succeeded'])),
            'subscriptions_by_package' => $this->charts->distribution('subscriptions', 'package_id', $from, $to, 'created_at', $filters),
            'users_by_country' => $this->charts->distribution('users', 'country', $from, $to, 'created_at', $filters, 15),
        ];

        return view('admin.charts.index', compact('metrics', 'from', 'to', 'grain', 'filters'));
    }

    public function export(Request $request, string $metric): StreamedResponse
    {
        [$from, $to] = $this->range($request);
        $grain = $request->string('grain', 'day')->toString();

        $series = match ($metric) {
            'messages' => $this->charts->histogram('messages', 'created_at', $from, $to, $grain),
            'revenue' => $this->charts->sumOverTime('payment_transactions', 'amount', $from, $to, $grain, ['status' => 'succeeded']),
            default => $this->charts->histogram('users', 'created_at', $from, $to, $grain),
        };

        $csv = $this->charts->toCsv($series);

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, 'chart-'.$metric.'.csv', ['Content-Type' => 'text/csv']);
    }

    /** @return array{0: string, 1: string} */
    private function range(Request $request): array
    {
        $to = $request->date('to') ?? now();
        $from = $request->date('from') ?? $to->copy()->subDays(30);

        return [$from->toDateString(), $to->toDateString()];
    }
}
