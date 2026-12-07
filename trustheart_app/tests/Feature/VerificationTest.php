<?php

use App\Models\User;
use App\Services\Verification\LivenessAnalyzer;

it('fails liveness when too few frames are captured', function () {
    $result = (new LivenessAnalyzer)->analyse(
        [['t' => 0, 'yaw' => 0, 'pitch' => 0, 'quality' => 1]],
        ['left', 'right', 'up', 'down']
    );

    expect($result['passed'])->toBeFalse()
        ->and($result['reasons'][0])->toContain('Too few frames');
});

it('passes liveness when all challenge directions are completed with smooth motion', function () {
    $frames = [];
    for ($i = 0; $i < 40; $i++) {
        $frames[] = [
            't' => $i * 0.1,
            'yaw' => sin($i / 4) * 30,
            'pitch' => cos($i / 5) * 20,
            'quality' => 1,
        ];
    }

    $result = (new LivenessAnalyzer)->analyse($frames, ['left', 'right', 'up', 'down']);

    expect($result['completed'])->toContain('left')
        ->and($result['completed'])->toContain('right')
        ->and($result['passed'])->toBeTrue();
});

it('requires 18+ age on registration', function () {
    $underage = User::factory()->make(['dob' => now()->subYears(10)]);

    expect($underage->isAdult())->toBeFalse();
});

it('grants a verification badge only for approved verifications', function () {
    $user = User::factory()->create();

    expect($user->isFaceVerified())->toBeFalse();

    $user->verifications()->create([
        'type' => \App\Enums\VerificationType::Face,
        'status' => \App\Enums\VerificationStatus::Approved,
    ]);

    expect($user->fresh()->isFaceVerified())->toBeTrue();
});
