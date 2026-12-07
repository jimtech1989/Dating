@extends('layouts.app')
@section('title', 'Edit Profile — LoveConnect')
@section('content')
<div class="container-wide auth-wrap" style="padding-top:40px;">
    <div class="auth-card auth-card-wide">
        <h1 class="auth-title">Edit Profile</h1>
        <p class="auth-sub">Profile completeness: <strong>{{ $profile->completeness ?? 0 }}%</strong> — complete profiles get 10x more views.</p>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('profile.update') }}" class="auth-grid">
            @csrf
            @method('PUT')
            <input name="name" value="{{ old('name', $user->name) }}" placeholder="Name" class="form-input form-input-plain">
            <input name="headline" value="{{ old('headline', $profile->headline) }}" placeholder="Headline (e.g. Adventurous soul seeking travel buddy)" class="form-input form-input-plain">
            <textarea name="bio" placeholder="About you…" class="form-input form-input-plain" style="grid-column: span 2; min-height:110px; padding:12px 14px;">{{ old('bio', $profile->bio) }}</textarea>
            <input type="number" name="height_cm" value="{{ old('height_cm', $profile->height_cm) }}" placeholder="Height (cm)" class="form-input form-input-plain">
            <input name="education" value="{{ old('education', $profile->education) }}" placeholder="Education" class="form-input form-input-plain">
            <input name="religion" value="{{ old('religion', $profile->religion) }}" placeholder="Religion" class="form-input form-input-plain">
            <input name="occupation" value="{{ old('occupation', $profile->occupation) }}" placeholder="Occupation" class="form-input form-input-plain">
            <input name="city" value="{{ old('city', $user->city) }}" placeholder="City" class="form-input form-input-plain">
            <select name="visibility" class="form-input form-input-plain">
                <option value="public" @selected($profile->visibility === 'public')>Public profile</option>
                <option value="verified_only" @selected($profile->visibility === 'verified_only')>Visible to verified members only</option>
                <option value="hidden" @selected($profile->visibility === 'hidden')>Hidden</option>
            </select>
            <label class="remember-me"><input type="checkbox" name="incognito" value="1" @checked($profile->incognito)> Incognito mode (premium)</label>
            <label class="remember-me"><input type="checkbox" name="verified_only_inbox" value="1" @checked($profile->verified_only_inbox)> Only verified members can message me</label>
            <button class="btn btn-red btn-block btn-lg" style="grid-column: span 2;" type="submit">Save Profile</button>
        </form>

        <h2 class="auth-sub" style="margin-top:22px;"><strong>Your photos</strong> (min 3 recommended — camera-captured, moderated)</h2>
        <form method="POST" action="{{ route('profile.photos.upload') }}" enctype="multipart/form-data" class="auth-grid">
            @csrf
            <input type="file" name="photo" accept="image/*" required class="form-input form-input-plain">
            <button class="btn btn-outline-red" type="submit">Upload photo</button>
        </form>
    </div>
</div>
@endsection
