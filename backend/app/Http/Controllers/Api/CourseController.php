<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Exercise;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $locale = app()->getLocale();

        $courses = Course::where(function ($q) use ($user) {
            $q->where('is_public', true)->orWhere('created_by', $user->id);
        })->where('status', 'published')->with('modules')->get();

        return response()->json($courses->map(fn ($c) => $this->formatCourse($c, $locale)));
    }

    public function myCourses(Request $request)
    {
        $user = $request->user();
        $locale = app()->getLocale();

        $courses = Course::where('created_by', $user->id)->with('modules')->get();

        return response()->json($courses->map(fn ($c) => $this->formatCourse($c, $locale)));
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        $locale = app()->getLocale();

        $course = Course::where(function ($q) use ($user) {
            $q->where('is_public', true)->orWhere('created_by', $user->id);
        })->with('modules.exercises.translations')->findOrFail($id);

        return response()->json($this->formatCourseDetailed($course, $locale));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'age_group' => 'nullable|string',
            'is_public' => 'boolean',
            'status' => 'in:draft,published',
            'modules' => 'array',
            'modules.*.title' => 'required|string|max:255',
            'modules.*.description' => 'nullable|string',
            'modules.*.goal' => 'nullable|string|max:500',
            'modules.*.duration_weeks' => 'integer|min:1|max:12',
            'modules.*.exercise_ids' => 'array',
            'modules.*.exercise_ids.*' => 'exists:exercises,id',
        ]);

        $course = Course::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'age_group' => $data['age_group'] ?? null,
            'is_public' => $data['is_public'] ?? false,
            'created_by' => $user->id,
            'status' => $data['status'] ?? 'draft',
        ]);

        if (!empty($data['modules'])) {
            foreach ($data['modules'] as $i => $modData) {
                $module = $course->modules()->create([
                    'title' => $modData['title'],
                    'description' => $modData['description'] ?? null,
                    'goal' => $modData['goal'] ?? null,
                    'duration_weeks' => $modData['duration_weeks'] ?? 1,
                    'order' => $i,
                ]);

                if (!empty($modData['exercise_ids'])) {
                    foreach ($modData['exercise_ids'] as $j => $exId) {
                        $module->exercises()->attach($exId, [
                            'order' => $j,
                            'repetitions' => 5,
                            'duration_minutes' => 5,
                        ]);
                    }
                }
            }
        }

        return response()->json($this->formatCourseDetailed($course->fresh('modules.exercises'), app()->getLocale()), 201);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        $course = Course::where('created_by', $user->id)->findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'age_group' => 'nullable|string',
            'is_public' => 'boolean',
            'status' => 'in:draft,published',
        ]);

        $course->update($data);
        return response()->json($course->fresh());
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $course = Course::where('created_by', $user->id)->findOrFail($id);
        $course->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function addModule(Request $request, $courseId)
    {
        $user = $request->user();
        $course = Course::where('created_by', $user->id)->findOrFail($courseId);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'goal' => 'nullable|string|max:500',
            'duration_weeks' => 'integer|min:1|max:12',
            'exercise_ids' => 'array',
            'exercise_ids.*' => 'exists:exercises,id',
        ]);

        $module = $course->modules()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'goal' => $data['goal'] ?? null,
            'duration_weeks' => $data['duration_weeks'] ?? 1,
            'order' => $course->modules()->count(),
        ]);

        if (!empty($data['exercise_ids'])) {
            foreach ($data['exercise_ids'] as $j => $exId) {
                $module->exercises()->attach($exId, [
                    'order' => $j,
                    'repetitions' => 5,
                    'duration_minutes' => 5,
                ]);
            }
        }

        return response()->json($module->fresh('exercises'), 201);
    }

    public function destroyModule(Request $request, $courseId, $moduleId)
    {
        $user = $request->user();
        $course = Course::where('created_by', $user->id)->findOrFail($courseId);
        $module = $course->modules()->findOrFail($moduleId);
        $module->delete();
        return response()->json(['message' => 'Deleted']);
    }

    private function formatCourse(Course $c, string $locale): array
    {
        return [
            'id' => $c->id,
            'title' => $c->title,
            'description' => $c->description,
            'age_group' => $c->age_group,
            'is_public' => $c->is_public,
            'status' => $c->status,
            'modules_count' => $c->modules->count(),
            'modules' => $c->modules->map(fn ($m) => [
                'id' => $m->id,
                'title' => $m->title,
                'goal' => $m->goal,
                'duration_weeks' => $m->duration_weeks,
            ]),
        ];
    }

    private function formatCourseDetailed(Course $c, string $locale): array
    {
        $data = $this->formatCourse($c, $locale);
        $data['modules'] = $c->modules->map(fn ($m) => [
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
                'repetitions' => $ex->pivot->repetitions,
                'duration_minutes' => $ex->pivot->duration_minutes,
            ]),
        ]);
        return $data;
    }
}
