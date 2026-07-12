<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\ExerciseLog;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index(Request $request)
    {
        $query = Exercise::with('translations')->where('is_active', true);

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('age_group')) {
            $query->where('age_group', $request->age_group);
        }

        if ($request->has('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        if ($request->has('limit')) {
            $query->limit($request->limit);
        }

        $locale = app()->getLocale();

        return response()->json(
            $query->get()->map(fn ($ex) => $this->formatExercise($ex, $locale))
        );
    }

    public function show(Request $request, $id)
    {
        $exercise = Exercise::with('translations')
            ->where('is_active', true)
            ->findOrFail($id);

        $locale = app()->getLocale();

        return response()->json($this->formatExercise($exercise, $locale, true));
    }

    public function log(Request $request, $id)
    {
        $user = $request->user();
        $childId = $request->get('child_id');
        $child = $childId ? $user->children()->find($childId) : $user->activeChild;

        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $exercise = Exercise::findOrFail($id);

        $data = $request->validate([
            'duration' => 'sometimes|integer|min:0',
            'rating' => 'sometimes|integer|min:1|max:5',
        ]);

        $log = ExerciseLog::create([
            'child_id' => $child->id,
            'exercise_id' => $exercise->id,
            'date' => now(),
            'duration' => $data['duration'] ?? $exercise->duration,
            'rating' => $data['rating'] ?? 3,
        ]);

        return response()->json([
            'id' => $log->id,
            'message' => 'Exercise logged successfully',
        ], 201);
    }

    private function formatExercise(Exercise $exercise, string $locale, bool $detailed = false): array
    {
        $translation = $exercise->translate($locale, true);

        $data = [
            'id' => $exercise->id,
            'title' => $translation?->title ?? '',
            'category' => $exercise->category,
            'age_group' => $exercise->age_group,
            'difficulty' => $exercise->difficulty,
            'duration' => $exercise->duration,
            'repetitions' => $exercise->repetitions,
        ];

        if ($detailed) {
            $data['video_url'] = $exercise->video_url;
            $data['description'] = $translation?->description ?? '';
            $data['steps'] = $translation?->steps ?? '';
            $data['benefit'] = $translation?->benefit ?? '';
        }

        return $data;
    }
}
