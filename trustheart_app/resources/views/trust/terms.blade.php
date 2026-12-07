@extends('layouts.app')
@section('title', ($page->title ?? 'Terms of Service').' — LoveConnect')
@section('content')
<div class="container-wide" style="padding:50px 0; max-width:860px;">
    <h1 class="section-title">{{ $page->title ?? 'Terms of Service' }}</h1>
    <div class="about-card" style="margin-top:26px;">
        {!! $page->body ?? '<p>Terms of Service content is managed from the admin CMS.</p>' !!}
    </div>
</div>
@endsection
