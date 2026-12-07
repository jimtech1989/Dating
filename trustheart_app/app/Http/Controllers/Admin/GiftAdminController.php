<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gift;

/**
 * Gift catalogue console (F-WC9): upload-only art, credit pricing.
 */
class GiftAdminController extends Controller
{
    public function index()
    {
        return view('admin.gifts.index', [
            'gifts' => Gift::query()->withCount('sends')->orderBy('category')->orderBy('name')->paginate(30),
        ]);
    }
}
