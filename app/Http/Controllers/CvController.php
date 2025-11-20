<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Portfolio;

class CvController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $skills = Skill::all();
        $experiences = Experience::all();
        $educations = Education::all();
        $portfolios = Portfolio::all();

        return view('cv', compact('profile', 'skills', 'experiences', 'educations', 'portfolios'));
    }
}