<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Support\Str;

class InformationController extends Controller
{
    public function footer_page($slug)
    {
        $content = Page::where('type', 'footer')->get()
            ->first(fn ($page) => Str::slug(str_replace('&', ' and ', $page->name)) === $slug);

        abort_if(!$content, 404);

        return view('frontend.information.footer_page', compact('content'));
    }
}
