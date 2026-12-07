<div class="verify-stage" x-data="livenessCapture">
    <video x-ref="video" playsinline muted class="verify-video"></video>

    <p class="auth-sub">Challenge order: <strong>{{ implode(' → ', $challenge) }}</strong></p>

    <template x-if="status === 'idle'">
        <button class="btn btn-red btn-lg" @click="start()">Start Live Verification</button>
    </template>
    <template x-if="status === 'challenging'">
        <div class="verify-challenge">
            <p class="verify-direction">Turn your head → <strong x-text="challenge[directionIndex]"></strong></p>
            <button class="btn btn-red" @click="submit()">Submit Capture</button>
        </div>
    </template>

    @if ($status === 'failed')
        <div class="alert alert-error">{{ $reason }}</div>
    @endif
</div>
