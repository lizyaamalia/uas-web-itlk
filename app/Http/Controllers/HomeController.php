<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Page;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $pages = Page::pluck('content', 'key');

        $missions = collect(explode("\n", $pages['misi'] ?? ''))
            ->filter()
            ->map(function (string $line, int $index) {
                [$title, $description] = array_pad(explode('::', $line, 2), 2, '');

                return [
                    'title' => $title,
                    'description' => $description,
                    'icon' => ['menu_book', 'biotech', 'public'][$index] ?? 'check_circle',
                ];
            });

        return view('home', [
            'pages' => $pages,
            'missions' => $missions,
            'news' => News::query()->orderByDesc('published_at')->limit(3)->get(),
            'announcements' => Announcement::query()->orderByDesc('published_at')->limit(3)->get(),
            'programs' => StudyProgram::query()->withCount('researchers')->orderBy('id')->get(),
            'facilities' => Facility::query()->orderBy('id')->get(),
            'publications' => Publication::query()
                ->published()
                ->with(['researchers.studyProgram'])
                ->orderByDesc('year')
                ->orderBy('id')
                ->limit(3)
                ->get(),
            'stats' => [
                'publications' => Publication::query()->published()->count(),
                'researchers' => Researcher::query()->count(),
                'programs' => StudyProgram::query()->count(),
            ],
            'typeMeta' => [
                'jurnal' => ['label' => 'Jurnal', 'variant' => 'primary'],
                'prosiding' => ['label' => 'Prosiding', 'variant' => 'success'],
                'buku' => ['label' => 'Buku Ajar', 'variant' => 'warning'],
                'tesis' => ['label' => 'Tesis', 'variant' => 'neutral'],
            ],
        ]);
    }
}
