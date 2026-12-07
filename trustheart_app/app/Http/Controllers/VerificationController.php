<?php

namespace App\Http\Controllers;

use App\Services\Verification\FaceVerificationService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function show(Request $request)
    {
        return view('verification.show', [
            'user' => $request->user()->load('verifications'),
            'trustCopy' => config('trustheart.verification.trust_copy'),
        ]);
    }

    /**
     * One live capture attempt. The browser component streams downsampled
     * motion frames (yaw/pitch per frame) + optional base64 stills; uploads
     * of static selfies are rejected by design — the endpoint only accepts
     * frame series produced by the camera capture pipeline.
     */
    public function attempt(Request $request, FaceVerificationService $verification)
    {
        $request->validate([
            'frames' => 'required|array|min:10|max:240',
            'frames.*.t' => 'required|numeric',
            'frames.*.yaw' => 'required|numeric',
            'frames.*.pitch' => 'required|numeric',
            'frames.*.quality' => 'required|numeric|between:0,1',
            'challenge' => 'required|array|min:4',
            'challenge.*' => 'in:left,right,up,down',
            'capture' => 'nullable|string', // base64 of the capture (camera only)
            'profile_photo' => 'nullable|string',
        ]);

        $result = $verification->processAttempt(
            $request->user(),
            $request->input('frames'),
            $request->input('challenge'),
            $request->input('profile_photo'),
            $request->input('capture')
        );

        return response()->json($result);
    }
}
