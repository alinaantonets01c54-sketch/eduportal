<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Course, Enrollment, User};

class StatisticsController extends Controller
{
    private function stats(): array
    {
        return [
            'Усього дисциплін' => Course::count(),
            'Опубліковані' => Course::where('status', 'published')->count(),
            'Користувачів у БД' => User::count(),
            'Активних заявок' => Enrollment::where('status', 'active')->count(),
        ];
    }

    private function top()
    {
        return Course::with('direction')->withCount('activeEnrollments')
            ->orderByDesc('active_enrollments_count')->orderBy('id')->limit(5)->get();
    }

    public function dashboard()
    {
        return view('admin.index', ['stats' => $this->stats(), 'top' => $this->top()]);
    }

    public function index()
    {
        $stats = $this->stats();
        $top = $this->top();
        $users = User::select('id', 'name', 'email', 'role')->withCount(['enrollments' =>
            fn ($q) => $q->where('status', 'active')])->orderBy('id')->paginate(15);
        return view('admin.statistics', compact('stats', 'top', 'users'));
    }

    public function courseEnrollments(Course $course)
    {
        $enrollments = $course->enrollments()->with('user')->latest()->paginate(15);
        return view('admin.courses.enrollments', compact('course', 'enrollments'));
    }
}
