@extends('admin.layout')
@section('title', 'Media Library')
@section('subtitle', 'Upload-only images, stored above webroot, served via signed URLs (F-IMG)')

@section('content')
<form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="admin-filter-form">
    @csrf
    <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp" required>
    <input type="text" name="alt_text" placeholder="{{ __('Alt text (required)') }}" required maxlength="180">
    <input type="text" name="caption" placeholder="{{ __('Caption') }}" maxlength="300">
    <input type="text" name="credit" placeholder="{{ __('Credit') }}" maxlength="120">
    <button type="submit">{{ __('Upload') }}</button>
</form>

<div class="admin-filters">
    <form method="GET" class="admin-filter-form">
        <input type="text" name="q" value="{{ $q }}" placeholder="{{ __('Search filename…') }}">
        <button type="submit">{{ __('Search') }}</button>
        <a href="{{ route('admin.media.audit') }}">{{ __('View audit log') }}</a>
    </form>
</div>

<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>{{ __('File') }}</th><th>{{ __('Alt text') }}</th><th>{{ __('Size') }}</th><th>{{ __('Uploaded') }}</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($media as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->original_name }}<br><small>{{ $item->mime }}</small></td>
                <td>
                    <form method="POST" action="{{ route('admin.media.update', $item) }}" class="admin-inline-form">
                        @csrf @method('PUT')
                        <input type="text" name="alt_text" value="{{ $item->alt_text }}" maxlength="180">
                        <button type="submit">{{ __('Save') }}</button>
                    </form>
                </td>
                <td>{{ number_format($item->size / 1024) }} KB</td>
                <td>{{ $item->created_at?->diffForHumans() }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.media.destroy', $item) }}">
                        @csrf @method('DELETE')
                        <button type="submit">{{ __('Trash') }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">{{ __('No media uploaded yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $media->links() }}
@endsection
