<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Portfolio;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $educations = Education::all();
        $experiences = Experience::all();
        $skills = Skill::all();
        $portfolios = Portfolio::all();

        return view('cv', compact('profile', 'educations', 'experiences', 'skills', 'portfolios'));
    }
}

