<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::where('status', 'published')
            ->orderByRaw('COALESCE(event_date, created_at) DESC')
            ->paginate(12);

        return view('frontend.galleries.index', compact('galleries'));
    }
}
