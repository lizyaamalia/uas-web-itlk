<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Publication;
use App\Models\Researcher;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'cards' => [
                ['label' => 'Publikasi', 'count' => Publication::count(), 'icon' => 'article'],
                ['label' => 'Dosen Peneliti', 'count' => Researcher::count(), 'icon' => 'school'],
                ['label' => 'Berita', 'count' => News::count(), 'icon' => 'newspaper'],
                ['label' => 'Pengumuman', 'count' => Announcement::count(), 'icon' => 'campaign'],
                ['label' => 'Program Studi', 'count' => StudyProgram::count(), 'icon' => 'account_balance'],
                ['label' => 'Fasilitas', 'count' => Facility::count(), 'icon' => 'apartment'],
            ],
        ]);
    }
}
