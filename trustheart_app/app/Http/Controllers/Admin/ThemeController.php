<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    /** The 10 admin-switchable bright themes (slug => label). */
    public const THEMES = [
        'love' => 'Love Red',
        'ocean' => 'Ocean Blue',
        'emerald' => 'Emerald',
        'royal' => 'Royal Purple',
        'sunset' => 'Sunset Orange',
        'bubblegum' => 'Bubblegum',
        'teal' => 'Teal',
        'indigo' => 'Indigo',
        'gold' => 'Golden Hour',
        'cyan' => 'Cyan Pop',
    ];

    /** Resolve the active theme slug. */
    public static function active(): string
    {
        try {
            $value = Setting::read('appearance.theme', 'love');
        } catch (\Throwable) {
            return 'love';
        }

        $slug = is_array($value) ? ($value['data'] ?? null) : $value;
        $slug = is_string($slug) ? $slug : 'love';

        return array_key_exists($slug, self::THEMES) ? $slug : 'love';
    }

    /** Persist the active theme. */
    public function update(Request $request)
    {
        $slug = (string) $request->input('theme', 'love');

        if (! array_key_exists($slug, self::THEMES)) {
            $slug = 'love';
        }

        Setting::write('appearance.theme', $slug, 'appearance');

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Theme switched to '.self::THEMES[$slug].'.');
    }
}
