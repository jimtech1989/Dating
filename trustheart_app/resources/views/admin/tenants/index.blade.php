@extends('admin.layout')
@section('title', 'Tenants')
@section('subtitle', 'AMOUR.COM + tenant domains — full data, branding and key isolation')

@section('content')
<form method="POST" action="{{ route('admin.tenants.store') }}" class="admin-filter-form">
    @csrf
    <input type="text" name="host" placeholder="{{ __('host (amour.xx)') }}" required maxlength="150">
    <input type="text" name="name" placeholder="{{ __('Name') }}" required maxlength="120">
    <input type="text" name="brand_name" placeholder="{{ __('Brand name') }}" required maxlength="120">
    <input type="text" name="tagline" placeholder="{{ __('Tagline') }}" maxlength="180">
    <input type="text" name="locale" placeholder="{{ __('Locale') }}" value="en" required maxlength="5">
    <input type="text" name="base_currency" placeholder="{{ __('Currency') }}" value="USD" required maxlength="3">
    <input type="text" name="region" placeholder="{{ __('Region') }}" value="global" required maxlength="40">
    <button type="submit">{{ __('Create tenant') }}</button>
</form>

<table class="admin-table">
    <thead>
        <tr><th>{{ __('Host') }}</th><th>{{ __('Brand') }}</th><th>{{ __('Locale') }}</th><th>{{ __('Currency') }}</th><th>{{ __('Region') }}</th><th>{{ __('Status') }}</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($tenants as $tenant)
            <tr @class(['admin-row-current' => $tenant->id === $currentId])>
                <td>
                    <strong>{{ $tenant->host }}</strong>
                    @if ($tenant->is_main) <span class="admin-badge">{{ __('MAIN') }}</span> @endif
                </td>
                <td>{{ $tenant->brand_name }}</td>
                <td>{{ $tenant->locale }}{{ $tenant->rtl ? ' (RTL)' : '' }}</td>
                <td>{{ $tenant->base_currency }}</td>
                <td>{{ $tenant->region }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.tenants.update', $tenant) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="active" value="{{ $tenant->active ? 0 : 1 }}">
                        <button type="submit">{{ $tenant->active ? __('Active') : __('Disabled') }}</button>
                    </form>
                </td>
                <td><a href="{{ route('admin.tenants.audit', $tenant) }}">{{ __('Audit log') }}</a></td>
            </tr>
        @empty
            <tr><td colspan="7">{{ __('No tenants yet — run the seeder.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $tenants->links() }}
@endsection
