<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpBlock;
use App\Services\Security\HardeningService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Admin hardening panel (F-SEC2): live audit score, findings and IP blocks.
 */
class HardeningController extends Controller
{
    public function __construct(private HardeningService $hardening)
    {
    }

    public function index()
    {
        return view('admin.hardening.index', [
            'audit' => $this->hardening->audit(),
            'blocks' => IpBlock::query()->orderByDesc('created_at')->paginate(30),
        ]);
    }

    public function blockIp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ip' => ['required', 'ip', 'max:45'],
            'reason' => ['nullable', 'string', 'max:180'],
        ]);

        $this->hardening->blockIp($data['ip'], $data['reason'] ?? 'admin console');

        return back()->with('status', 'IP '.$data['ip'].' blocked.');
    }

    public function unblockIp(IpBlock $block): RedirectResponse
    {
        $block->update(['active' => false]);

        return back()->with('status', 'IP unblocked.');
    }
}
