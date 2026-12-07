<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>LoveConnect Invoice #{{ $purchase->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #22293A; }
        h1 { color: #E4293F; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #E5E7EB; padding: 9px 12px; text-align: left; font-size: 13px; }
        .totals { text-align: right; margin-top: 14px; font-size: 14px; }
    </style>
</head>
<body>
    <h1>LoveConnect</h1>
    <p>Invoice #{{ $purchase->id }} · {{ $purchase->created_at->format('d M Y') }}</p>
    <p>Billed to: {{ $purchase->user?->name }} ({{ $purchase->user?->email }})</p>
    <table>
        <thead>
            <tr><th>Package</th><th>Currency</th><th>Amount</th><th>Amount (KES canonical)</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $purchase->package?->name }}</td>
                <td>{{ $purchase->currency }}</td>
                <td>{{ number_format((float) $purchase->amount_charged, 2) }}</td>
                <td>{{ number_format((float) $purchase->amount_kes, 2) }}</td>
            </tr>
        </tbody>
    </table>
    <p class="totals"><strong>FX rate snapshot:</strong> {{ $purchase->fx_rate }} · <strong>Gateway:</strong> {{ $purchase->gateway }}</p>
    <p style="margin-top:36px; font-size:11px; color:#6B7280;">
        LoveConnect (TrustHeart) · Find Love. Build Together. · This invoice was generated automatically.
    </p>
</body>
</html>
