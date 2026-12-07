@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
    <h1 class="installer-h1">Admin Dashboard</h1>
    <div class="kpi-grid">
        <div class="kpi"><small>Revenue ({{ $days }} days, KES)</small><strong>{{ number_format((float) $revenue, 0) }}</strong></div>
        <div class="kpi"><small>Signups ({{ $days }} days)</small><strong>{{ $signups }}</strong></div>
        <div class="kpi"><small>Pending verification reviews</small><strong>{{ $pendingReviews }}</strong></div>
        <div class="kpi"><small>Open reports</small><strong>{{ $openReports }}</strong></div>
        <div class="kpi"><small>Fraud blocks ({{ $days }} days)</small><strong>{{ $fraudBlocks }}</strong></div>
        <div class="kpi"><small>Total users</small><strong>{{ $totalUsers }}</strong></div>
        <div class="kpi"><small>Face verifications approved</small><strong>{{ $verifications['approved'] ?? 0 }}</strong></div>
        <div class="kpi"><small>Rejected verifications</small><strong>{{ $verifications['rejected'] ?? 0 }}</strong></div>
    </div>
@endsection
