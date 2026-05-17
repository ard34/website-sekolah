<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\News;
use App\Models\SchoolProfile;
use App\Models\Teacher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('frontend.home', [
            'profile' => $this->tableExists('school_profiles') ? SchoolProfile::first() : null,
            'latestNews' => $this->tableExists('news') ? News::where('status', 'published')
                ->whereNotNull('published_at')
                ->latest('published_at')
                ->limit(3)
                ->get() : collect(),
            'latestAnnouncements' => $this->tableExists('announcements') ? Announcement::where('status', 'published')
                ->whereNotNull('published_at')
                ->latest('published_at')
                ->limit(3)
                ->get() : collect(),
            'teachers' => $this->tableExists('teachers') ? Teacher::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(4)
                ->get() : collect(),
            'galleries' => $this->tableExists('galleries') ? Gallery::where('status', 'published')
                ->orderByRaw('COALESCE(event_date, created_at) DESC')
                ->limit(6)
                ->get() : collect(),
        ]);
    }

    private function tableExists(string $table): bool
    {
        return Schema::hasTable($table);
    }
}
