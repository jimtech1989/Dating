@extends('admin.layout')
@section('title', 'Users')
@section('content')
    <h1 class="installer-h1">User Management</h1>
    <form method="GET" style="margin:14px 0; display:flex; gap:10px;">
        <input name="q" value="{{ request('q') }}" placeholder="Search name, email, phone…" style="padding:10px 14px; border:1.5px solid #E5E7EB; border-radius:9px; min-width:280px;">
        <select name="status" style="padding:10px 14px; border:1.5px solid #E5E7EB; border-radius:9px;">
            <option value="">All statuses</option>
            <option value="banned" @selected(request('status') === 'banned')>Banned</option>
            <option value="unverified" @selected(request('status') === 'unverified')>Unverified</option>
        </select>
        <button class="btn btn-red btn-sm" type="submit">Search</button>
    </form>
    <table class="admin-table">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Country</th><th>Fraud score</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->country }}</td>
                <td>{{ $user->fraud_score }}</td>
                <td>{{ $user->is_banned ? '🚫 Banned' : 'Active' }}</td>
                <td><a class="link-red-bold" href="{{ route('admin.users.show', $user) }}">View</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px;">{{ $users->links() }}</div>
@endsection
