@extends('admin.layout')
@section('title', 'SEO Console')
@section('subtitle', 'Titles, meta, OG images, schema, noindex — fully admin-editable (F-SEO8)')

@section('content')
<h2 class="admin-section-title">{{ __('Global SEO settings') }}</h2>
<table class="admin-table">
    <thead><tr><th>{{ __('Key') }}</th><th>{{ __('Value') }}</th></tr></thead>
    <tbody>
        @forelse ($globals as $global)
            <tr>
                <td><code>{{ $global->key }}</code></td>
                <td>
                    <form method="POST" action="{{ route('admin.seo.global.update', $global) }}" enctype="multipart/form-data" class="admin-inline-form">
                        @csrf @method('PUT')
                        <input type="text" name="value" value="{{ $global->value }}" maxlength="5000">
                        <input type="file" name="media" accept=".jpg,.jpeg,.png,.webp">
                        <button type="submit">{{ __('Save') }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="2">{{ __('No global SEO rows yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $globals->links() }}

<h2 class="admin-section-title">{{ __('Per-page SEO') }}</h2>
<form method="POST" action="{{ route('admin.seo.pages.store') }}" class="admin-filter-form">
    @csrf
    <input type="text" name="slug" placeholder="{{ __('Slug (/)') }}" required maxlength="180">
    <input type="text" name="locale" placeholder="{{ __('Locale') }}" value="en" required maxlength="5">
    <input type="text" name="title" placeholder="{{ __('Title') }}" required maxlength="180">
    <input type="text" name="description" placeholder="{{ __('Description') }}" maxlength="500">
    <button type="submit">{{ __('Add page SEO') }}</button>
</form>

<table class="admin-table">
    <thead><tr><th>{{ __('Slug') }}</th><th>{{ __('Locale') }}</th><th>{{ __('Title') }}</th><th>{{ __('Noindex') }}</th></tr></thead>
    <tbody>
        @forelse ($pages as $page)
            <tr>
                <td><code>{{ $page->slug }}</code></td>
                <td>{{ $page->locale }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.seo.pages.update', $page) }}" enctype="multipart/form-data" class="admin-inline-form">
                        @csrf @method('PUT')
                        <input type="text" name="title" value="{{ $page->title }}" maxlength="180">
                        <input type="text" name="description" value="{{ $page->description }}" maxlength="500">
                        <input type="file" name="og_media" accept=".jpg,.jpeg,.png,.webp">
                        <input type="hidden" name="noindex" value="0">
                        <label><input type="checkbox" name="noindex" value="1" @checked($page->noindex)> noindex</label>
                        <button type="submit">{{ __('Save') }}</button>
                    </form>
                </td>
                <td>{{ $page->noindex ? '✓' : '—' }}</td>
            </tr>
        @empty
            <tr><td colspan="4">{{ __('No page SEO rows yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $pages->links() }}
@endsection
