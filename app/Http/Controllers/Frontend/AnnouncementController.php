<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::where('status', 'published')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        return view('frontend.announcements.index', compact('announcements'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::with('user')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->firstOrFail();

        return view('frontend.announcements.show', compact('announcement'));
    }
}
