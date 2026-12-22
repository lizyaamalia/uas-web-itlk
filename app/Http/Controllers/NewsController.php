<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\News;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('news.index', [
            'news' => News::query()->orderByDesc('published_at')->paginate(10),
            'announcements' => Announcement::query()->orderByDesc('published_at')->limit(3)->get(),
        ]);
    }

    public function show(News $news): View
    {
        return view('news.show', [
            'news' => $news,
            'announcements' => Announcement::query()->orderByDesc('published_at')->limit(3)->get(),
        ]);
    }
}
