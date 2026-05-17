<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalNews' => News::count(),
            'publishedNews' => News::where('status', 'published')->count(),
            'draftNews' => News::where('status', 'draft')->count(),
        ]);
    }
}
