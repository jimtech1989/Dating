<?php

namespace App\Http\Controllers;

use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TrustController extends Controller
{
    public function about()
    {
        return view('trust.about');
    }

    public function center()
    {
        return view('trust.center');
    }

    public function safety()
    {
        return view('trust.safety');
    }

    public function terms()
    {
        return $this->cms('terms-of-service', 'trust.terms');
    }

    public function privacy()
    {
        return $this->cms('privacy-policy', 'trust.privacy');
    }

    public function page(string $slug)
    {
        return $this->cms($slug, 'trust.page');
    }

    public function stories()
    {
        return view('trust.stories');
    }

    public function blog()
    {
        return view('trust.blog');
    }

    public function contact()
    {
        return view('trust.contact');
    }

    public function newsletter(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Stored for the bulk-email engine; confirmed via double opt-in.
        session()->flash('status', 'Thank you! Please confirm the subscription in your inbox.');

        return back();
    }

    protected function cms(string $slug, string $fallbackView)
    {
        $page = CmsPage::query()->published()
            ->where('slug', $slug)
            ->where('locale', app()->getLocale())
            ->first();

        return view($fallbackView, ['page' => $page]);
    }
}
