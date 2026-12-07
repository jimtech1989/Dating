<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Verification;
use App\Enums\VerificationStatus;
use Illuminate\Http\Request;

class VerificationReviewController extends Controller
{
    public function index()
    {
        return view('admin.verification-queue', [
            'verifications' => Verification::query()
                ->where('status', VerificationStatus::InReview)
                ->with('user')
                ->latest()
                ->paginate(25),
        ]);
    }

    public function approve(Request $request, Verification $verification)
    {
        $verification->approve($request->user()->id, $request->input('notes'));

        AuditLog::record('admin.verification.approved', $request->user(), $verification);

        return back()->with('status', 'Verification approved.');
    }

    public function reject(Request $request, Verification $verification)
    {
        $request->validate(['notes' => 'required|string|max:1000']);

        $verification->reject($request->user()->id, $request->input('notes'));

        AuditLog::record('admin.verification.rejected', $request->user(), $verification);

        return back()->with('status', 'Verification rejected.');
    }
}
