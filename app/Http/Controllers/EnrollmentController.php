<?php

namespace App\Http\Controllers;

use App\Models\{Course, Enrollment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    public function store(Request $request, Course $course)
    {
        DB::transaction(function () use ($request, $course) {
            $locked = Course::lockForUpdate()->findOrFail($course->id);
            $userId = $request->user()->id;
            $existing = $locked->enrollments()->where('user_id', $userId)->first();
            if ($locked->status !== 'published' || $locked->starts_at->lte(now())) {
                throw ValidationException::withMessages(['enrollment' => 'Запис на потік закрито']);
            }
            if ($existing?->status === 'active') {
                throw ValidationException::withMessages(['enrollment' => 'Заявка вже існує']);
            }
            if ($locked->activeEnrollments()->count() >= $locked->capacity) {
                throw ValidationException::withMessages(['enrollment' => 'Вільних місць немає']);
            }
            Enrollment::updateOrCreate(['course_id' => $locked->id, 'user_id' => $userId],
                ['status' => 'active']);
        }, 3);
        return back()->with('success', 'Заявку на потік подано');
    }

    public function destroy(Request $request, Course $course)
    {
        DB::transaction(function () use ($request, $course) {
            $locked = Course::lockForUpdate()->findOrFail($course->id);
            $enrollment = $locked->enrollments()
                ->where('user_id', $request->user()->id)
                ->where('status', 'active')->firstOrFail();
            $enrollment->update(['status' => 'cancelled']);
        }, 3);
        return back()->with('success', 'Заявку скасовано');
    }
}
