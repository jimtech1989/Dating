@extends('admin.layout')
@section('title', 'Gift Catalogue')
@section('subtitle', 'Virtual gifts, credit-priced, upload-only art (F-WC9)')

@section('content')
<table class="admin-table">
    <thead><tr><th>{{ __('Gift') }}</th><th>{{ __('Category') }}</th><th>{{ __('Price (credits)') }}</th><th>{{ __('Sends') }}</th><th>{{ __('Status') }}</th></tr></thead>
    <tbody>
        @forelse ($gifts as $gift)
            <tr>
                <td>{{ $gift->name }}</td>
                <td>{{ $gift->category }}</td>
                <td>{{ number_format($gift->price_credits) }}</td>
                <td>{{ $gift->sends_count }}</td>
                <td>{{ $gift->active ? __('Active') : __('Inactive') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">{{ __('No gifts in catalogue yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $gifts->links() }}
@endsection
