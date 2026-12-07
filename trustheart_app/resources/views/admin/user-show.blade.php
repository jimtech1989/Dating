@extends('admin.layout')
@section('title', 'User '.$member->id)
@section('content')
    <h1 class="installer-h1">{{ $member->name }} <small style="font-size:13px; color:#6B7280;">#{{ $member->id }}</small></h1>
    <div class="kpi-grid">
        <div class="kpi"><small>Email</small><strong style="font-size:14px;">{{ $member->email }}</strong></div>
        <div class="kpi"><small>Phone</small><strong style="font-size:14px;">{{ $member->phone ?? '—' }}</strong></div>
        <div class="kpi"><small>Fraud score</small><strong>{{ $member->fraud_score }}</strong></div>
        <div class="kpi"><small>Photos</small><strong>{{ $member->photos->count() }}</strong></div>
    </div>
    <div style="display:flex; gap:10px; margin:16px 0;">
        @if (! $member->is_banned)
            <form method="POST" action="{{ route('admin.users.ban', $member) }}">@csrf
                <input name="reason" placeholder="Ban reason" required style="padding:9px 12px; border:1.5px solid #E5E7EB; border-radius:9px;">
                <button class="btn btn-red btn-sm" type="submit">Ban user</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.users.unban', $member) }}">@csrf
                <button class="btn btn-outline-red btn-sm" type="submit">Unban user</button>
            </form>
        @endif
    </div>
    <h2 class="installer-h1" style="font-size:20px;">Verifications</h2>
    <table class="admin-table">
        <thead><tr><th>Type</th><th>Status</th><th>Confidence</th><th>Liveness</th><th>Created</th></tr></thead>
        <tbody>
        @foreach ($member->verifications as $verification)
            <tr>
                <td>{{ $verification->type->label() }}</td>
                <td>{{ $verification->status->label() }}</td>
                <td>{{ $verification->confidence }}</td>
                <td>{{ $verification->liveness_score }}</td>
                <td>{{ $verification->created_at->format('d M Y') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
