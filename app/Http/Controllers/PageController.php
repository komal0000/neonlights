<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('page', ['page' => Page::published()->where('slug', 'home')->firstOrFail()]);
    }

    public function show(Request $request): View|RedirectResponse
    {
        $path = trim($request->path(), '/');

        if ($path !== 'home' && $page = Page::published()->where('slug', $path)->first()) {
            return view('page', ['page' => $page]);
        }

        $to = $path === 'home' ? '/' : Redirect::where('from', $path)->value('to');
        abort_unless($to, 404);

        return redirect(safe_link($to), 301);
    }
}
