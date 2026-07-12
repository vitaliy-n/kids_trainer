<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseModuleProgress;
use Illuminate\Http\Request;

class CourseEnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $childId = $request->get('child_id');
        $child = $childId ? $user->children()->findOrFail($childId) : $user->activeChild;

        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $enrollments = CourseEnrollment::where('child_id', $child->id)
            ->with(['course.modules', 'moduleProgress'])
            ->get();

        return response()->json($enrollments->map(fn ($e) => $this->formatEnrollment($e)));
    }

    public function enroll(Request $request)
    {
        $user = $request->user();
        $childId = $request->get('child_id');
        $child = $childId ? $user->children()->findOrFail($childId) : $user->activeChild;

        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::where(function ($q) use ($user) {
            $q->where('is_public', true)->orWhere('created_by', $user->id);
        })->findOrFail($data['course_id']);

        $existing = CourseEnrollment::where('course_id', $course->id)
            ->where('child_id', $child->id)
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Already enrolled', 'enrollment_id' => $existing->id]);
        }

        $enrollment = CourseEnrollment::create([
            'course_id' => $course->id,
            'child_id' => $child->id,
            'status' => 'active',
        ]);

        foreach ($course->modules as $module) {
            CourseModuleProgress::create([
                'course_enrollment_id' => $enrollment->id,
                'course_module_id' => $module->id,
                'status' => 'not_started',
            ]);
        }

        return response()->json($this->formatEnrollment($enrollment->fresh(['course.modules', 'moduleProgress'])), 201);
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        $childIds = $user->children()->pluck('id');
        $enrollment = CourseEnrollment::whereIn('child_id', $childIds)
            ->with(['course.modules.exercises.translations', 'moduleProgress'])
            ->findOrFail($id);

        return response()->json($this->formatEnrollmentDetailed($enrollment));
    }

    public function startModule(Request $request, $enrollmentId, $moduleId)
    {
        $user = $request->user();
        $childIds = $user->children()->pluck('id');
        $enrollment = CourseEnrollment::whereIn('child_id', $childIds)->findOrFail($enrollmentId);

        $progress = $enrollment->moduleProgress()->firstOrCreate(
            ['course_module_id' => $moduleId],
            ['status' => 'not_started']
        );

        if ($progress->status === 'not_started') {
            $progress->update(['status' => 'in_progress', 'started_at' => now()]);
        }

        return response()->json(['status' => $progress->status]);
    }

    public function completeModule(Request $request, $enrollmentId, $moduleId)
    {
        $user = $request->user();
        $childIds = $user->children()->pluck('id');
        $enrollment = CourseEnrollment::whereIn('child_id', $childIds)->findOrFail($enrollmentId);

        $progress = $enrollment->moduleProgress()->firstOrCreate(
            ['course_module_id' => $moduleId],
            ['status' => 'not_started']
        );

        $progress->update(['status' => 'completed', 'completed_at' => now()]);

        $allDone = $enrollment->moduleProgress()->where('status', '!=', 'completed')->count() === 0;
        if ($allDone) {
            $enrollment->update(['status' => 'completed', 'completed_at' => now()]);
        }

        return response()->json(['status' => 'completed', 'course_completed' => $allDone]);
    }

    public function updateStatus(Request $request, $id)
    {
        $user = $request->user();
        $childIds = $user->children()->pluck('id');
        $enrollment = CourseEnrollment::whereIn('child_id', $childIds)->findOrFail($id);

        $data = $request->validate([
            'status' => 'in:active,paused',
        ]);

        $enrollment->update($data);
        return response()->json(['status' => $enrollment->status]);
    }

    private function formatEnrollment(CourseEnrollment $e): array
    {
        return [
            'id' => $e->id,
            'course_id' => $e->course_id,
            'child_id' => $e->child_id,
            'status' => $e->status,
            'course' => [
                'id' => $e->course->id,
                'title' => $e->course->title,
                'description' => $e->course->description,
                'modules_count' => $e->course->modules->count(),
            ],
            'modules_progress' => $e->moduleProgress->map(fn ($p) => [
                'module_id' => $p->course_module_id,
                'status' => $p->status,
            ]),
        ];
    }

    private function formatEnrollmentDetailed(CourseEnrollment $e): array
    {
        $data = $this->formatEnrollment($e);
        $locale = app()->getLocale();
        $data['course']['modules'] = $e->course->modules->map(fn ($m) => [
            'id' => $m->id,
            'title' => $m->title,
            'description' => $m->description,
            'goal' => $m->goal,
            'duration_weeks' => $m->duration_weeks,
            'order' => $m->order,
            'exercises' => $m->exercises->map(fn ($ex) => [
                'id' => $ex->id,
                'title' => $ex->translate($locale, true)?->title ?? '',
                'category' => $ex->category,
                'duration' => $ex->duration,
            ]),
            'progress' => $e->moduleProgress->firstWhere('course_module_id', $m->id)?->only(['status', 'started_at', 'completed_at']),
        ]);
        return $data;
    }
}
