<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\View\View;

class AcademicController extends Controller
{
    public function index(): View
    {
        return view('frontend.academic.index', [
            'profile' => SchoolProfile::first(),
        ]);
    }
}
