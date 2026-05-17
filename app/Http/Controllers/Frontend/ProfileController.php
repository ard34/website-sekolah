<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('frontend.profile.index', [
            'profile' => SchoolProfile::first(),
        ]);
    }

    public function visionMission(): View
    {
        return view('frontend.profile.vision-mission', [
            'profile' => SchoolProfile::first(),
        ]);
    }
}
