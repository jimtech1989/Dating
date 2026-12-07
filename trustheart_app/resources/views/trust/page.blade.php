@extends('layouts.app')
@section('title', ($page->title ?? 'LoveConnect').' — LoveConnect')
@section('content')
<div class="container-wide" style="padding:50px 0; max-width:860px;">
    <h1 class="section-title">{{ $page->title ?? 'Page' }}</h1>
    <div class="about-card" style="margin-top:26px;">
        {!! $page->body ?? '<p>Page content is managed from the admin CMS.</p>' !!}
    </div>
</div>
@endsection
