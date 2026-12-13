<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Direction;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::with('direction')->withCount('activeEnrollments')
            ->where('status', 'published')->where('starts_at', '>', now())
            ->orderBy('starts_at')->limit(5)->get();
        $publishedCount = Course::where('status', 'published')->count();
        $directionsCount = Direction::count();
        return view('home', compact('courses', 'publishedCount', 'directionsCount'));
    }

    public function about()
    {
        return view('about', ['about' => \App\Models\SiteSetting::about()]);
    }

    public function resources()
    {
        return view('resources');
    }
}
