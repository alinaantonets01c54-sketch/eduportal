<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\{StoreCourseRequest, UpdateCourseRequest};
use App\Models\{Course, Direction};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('direction')->withCount(['enrollments', 'activeEnrollments'])
            ->orderBy('code')->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $course = new Course(['status' => 'draft']);
        $directions = Direction::orderBy('name')->get();
        return view('admin.courses.create', compact('course', 'directions'));
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $request->safe()->except(['image']);
        $data['created_by'] = $request->user()->id;
        $path = $request->file('image')?->store('courses', 'public');
        $data['image_path'] = $path;
        try {
            Course::create($data);
        } catch (\Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }
        return redirect()->route('admin.courses.index')->with('success', 'Дисципліну створено');
    }

    public function show(Course $course)
    {
        $course->load(['direction', 'author'])->loadCount(['enrollments', 'activeEnrollments']);
        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $directions = Direction::orderBy('name')->get();
        return view('admin.courses.edit', compact('course', 'directions'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $data = $request->safe()->except(['image']);
        $path = $request->file('image')?->store('courses', 'public');
        try {
            $old = DB::transaction(function () use ($course, $data, $path) {
                $locked = Course::lockForUpdate()->findOrFail($course->id);
                if ($data['starts_at'] !== $locked->starts_at->format('Y-m-d\TH:i')
                    && Carbon::parse($data['starts_at'])->lte(now())) {
                    throw ValidationException::withMessages(['starts_at' => 'Дата старту має бути майбутньою']);
                }
                if ($data['capacity'] < $locked->activeEnrollments()->count()) {
                    throw ValidationException::withMessages(['capacity' => 'Квота менша за кількість активних заявок']);
                }
                $old = $locked->image_path;
                if ($path) $data['image_path'] = $path;
                $locked->update($data);
                return $old;
            }, 3);
        } catch (\Throwable $e) {
            if ($path) Storage::disk('public')->delete($path);
            throw $e;
        }
        if ($path && $old) Storage::disk('public')->delete($old);
        return redirect()->route('admin.courses.index')->with('success', 'Дисципліну оновлено');
    }

    public function destroy(Course $course)
    {
        [$archived, $path] = DB::transaction(function () use ($course) {
            $locked = Course::lockForUpdate()->findOrFail($course->id);
            if ($locked->enrollments()->exists()) {
                $locked->update(['status' => 'archived']);
                return [true, null];
            }
            $path = $locked->image_path;
            $locked->delete();
            return [false, $path];
        }, 3);
        if ($path) Storage::disk('public')->delete($path);
        return redirect()->route('admin.courses.index')->with('success',
            $archived ? 'Дисципліну архівовано' : 'Дисципліну видалено');
    }
}
