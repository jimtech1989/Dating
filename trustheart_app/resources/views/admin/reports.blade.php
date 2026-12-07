@extends('admin.layout')
@section('title', 'Reconciliation')
@section('content')
    <h1 class="installer-h1">Gateway Reconciliation</h1>
    <p class="installer-p">Completed transactions grouped by gateway &amp; currency with canonical KES totals (FX snapshots stored per transaction).</p>
    <table class="admin-table">
        <thead><tr><th>Gateway</th><th>Currency</th><th>Count</th><th>Settled amount</th><th>Canonical KES</th></tr></thead>
        <tbody>
        @foreach ($rows as $row)
            <tr>
                <td>{{ $row->gateway }}</td>
                <td>{{ $row->currency }}</td>
                <td>{{ $row->total_count }}</td>
                <td>{{ number_format((float) $row->total_amount, 2) }}</td>
                <td>{{ number_format((float) $row->total_kes, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
