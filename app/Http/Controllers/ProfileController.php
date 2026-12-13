<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $enrollments = $user->enrollments()->with('course')->latest()->paginate(15);
        $appeals = $user->appeals()->latest()->get();
        return view('profile.index', compact('user', 'enrollments', 'appeals'));
    }
}
