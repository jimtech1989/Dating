@extends('admin.layout')
@section('title', 'Verification Queue')
@section('content')
    <h1 class="installer-h1">Verification Review Queue</h1>
    <p class="installer-p">Manual review fallback for borderline liveness/face-match scores and duplicate-face flags.</p>
    <table class="admin-table">
        <thead><tr><th>ID</th><th>User</th><th>Type</th><th>Confidence</th><th>Liveness</th><th>Spoof</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse ($verifications as $verification)
            <tr>
                <td>{{ $verification->id }}</td>
                <td>{{ $verification->user?->name }} ({{ $verification->user?->email }})</td>
                <td>{{ $verification->type->label() }}</td>
                <td>{{ $verification->confidence }}</td>
                <td>{{ $verification->liveness_score }}</td>
                <td>{{ $verification->spoof_score }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.verification.approve', $verification) }}" style="display:inline;">@csrf
                        <button class="btn btn-red btn-sm" type="submit">Approve</button></form>
                    <form method="POST" action="{{ route('admin.verification.reject', $verification) }}" style="display:inline;">@csrf
                        <input name="notes" placeholder="Rejection reason" required style="padding:6px 8px; border:1.5px solid #E5E7EB; border-radius:7px; font-size:12px;">
                        <button class="btn btn-outline-red btn-sm" type="submit">Reject</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7">🎉 Queue is empty.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div style="margin-top:16px;">{{ $verifications->links() }}</div>
@endsection
