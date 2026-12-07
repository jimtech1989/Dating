@extends('admin.layout')
@section('title', 'Fraud Console')
@section('content')
    <h1 class="installer-h1">Fraud &amp; Risk Console</h1>
    <p class="installer-p">Risk scoring from device sharing, unverified status, scam-phrase density and AI fraud signals.</p>
    <table class="admin-table">
        <thead><tr><th>ID</th><th>User</th><th>Fraud score</th><th>Level</th><th>Face verified</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->fraud_score }}</td>
                <td>
                    @if ($user->fraud_score >= 70)<span style="color:#DC2626; font-weight:700;">HIGH</span>
                    @elseif ($user->fraud_score >= 40)<span style="color:#D97706; font-weight:700;">MEDIUM</span>
                    @else LOW @endif
                </td>
                <td>{{ $user->isFaceVerified() ? '✓' : '✕' }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.fraud.shadow-ban', $user) }}">@csrf
                        <button class="btn btn-outline-red btn-sm" type="submit">Shadow-ban</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px;">{{ $users->links() }}</div>
@endsection
