@extends('layouts.app')
@section('title', ($page->title ?? 'Privacy Policy').' — LoveConnect')
@section('content')
<div class="container-wide" style="padding:50px 0; max-width:860px;">
    <h1 class="section-title">{{ $page->title ?? 'Privacy Policy' }}</h1>
    <div class="about-card" style="margin-top:26px;">
        {!! $page->body ?? '<p>Privacy policy content is managed from the admin CMS. GDPR + Kenya DPA 2019 compliant.</p>' !!}
    </div>
</div>
@endsection
