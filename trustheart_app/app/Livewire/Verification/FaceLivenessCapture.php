<?php

namespace App\Livewire\Verification;

use App\Services\Verification\FaceVerificationService;
use Livewire\Component;

/**
 * Livewire wrapper around the camera liveness capture. The heavy lifting
 * (frame capture + challenge randomisation) runs client-side in Alpine
 * (resources/js/app.js — livenessCapture); this component receives the
 * analysed frame series and files the attempt server-side.
 */
class FaceLivenessCapture extends Component
{
    public array $challenge = [];

    public ?string $status = null;

    public ?string $reason = null;

    public function mount(FaceVerificationService $verification): void
    {
        $this->challenge = $verification->generateChallenge();
    }

    public function submitAttempt(array $frames, FaceVerificationService $verification): void
    {
        $result = $verification->processAttempt(auth()->user(), $frames, $this->challenge);

        $this->status = $result['status'];
        $this->reason = $result['reason'];

        if ($result['status'] === 'approved') {
            session()->flash('status', '🎉 Verified! Your face liveness badge is now active.');
            $this->redirect(route('verification.show'));
        }
    }

    public function render()
    {
        return view('livewire.verification.face-liveness-capture');
    }
}
