<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function show(string $slug)
    {
        $news = News::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('news.show', compact('news'));
    }
}
