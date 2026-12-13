<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Direction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:150'],
            'direction' => ['nullable', 'integer', 'exists:directions,id'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d',
                ...($request->filled('from') ? ['after_or_equal:from'] : [])],
        ]);
        if ($validator->fails()) {
            return redirect()->route('courses.index')->withErrors($validator);
        }
        $filters = $validator->validated();

        $query = Course::with('direction')->withCount('activeEnrollments')
            ->where('status', 'published');
        if (isset($filters['q']) && $filters['q'] !== '') {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%'.$filters['q'].'%')
                  ->orWhere('description', 'like', '%'.$filters['q'].'%');
            });
        }
        if (!empty($filters['direction'])) {
            $query->where('direction_id', $filters['direction']);
        }
        if (!empty($filters['from'])) {
            $query->whereDate('starts_at', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('starts_at', '<=', $filters['to']);
        }

        $courses = $query->orderBy('starts_at')->orderBy('id')->paginate(9)->withQueryString();
        $directions = Direction::orderBy('name')->get();
        return view('courses.index', compact('courses', 'directions'));
    }

    public function show(Course $course)
    {
        abort_unless($course->status === 'published', 404);
        $course->load('direction')->loadCount('activeEnrollments');
        $ownActive = auth()->check() && $course->activeEnrollments()
            ->where('user_id', auth()->id())->exists();
        return view('courses.show', compact('course', 'ownActive'));
    }
}
