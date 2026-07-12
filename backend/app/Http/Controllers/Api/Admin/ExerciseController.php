<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index()
    {
        return response()->json(
            Exercise::with('translations')->get()->map(fn ($ex) => [
                'id' => $ex->id,
                'title' => $ex->translate(app()->getLocale())?->title ?? '',
                'category' => $ex->category,
                'age_group' => $ex->age_group,
                'difficulty' => $ex->difficulty,
                'duration' => $ex->duration,
                'repetitions' => $ex->repetitions,
                'video_url' => $ex->video_url,
                'is_active' => $ex->is_active,
            ])
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'steps' => 'nullable|string',
            'benefit' => 'nullable|string',
            'category' => 'required|string',
            'age_group' => 'required|string',
            'difficulty' => 'required|integer|min:1|max:5',
            'duration' => 'required|integer|min:1',
            'repetitions' => 'required|integer|min:1',
            'video_url' => 'nullable|url',
        ]);

        $locale = $request->header('Accept-Language', 'uk');

        $exercise = Exercise::create($request->only(['category', 'age_group', 'difficulty', 'duration', 'repetitions', 'video_url']));
        $exercise->translations()->create([
            'locale' => $locale,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'steps' => $data['steps'] ?? null,
            'benefit' => $data['benefit'] ?? null,
        ]);

        return response()->json(['id' => $exercise->id], 201);
    }

    public function show($id)
    {
        return response()->json(Exercise::with('translations')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $exercise = Exercise::findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|string',
            'description' => 'nullable|string',
            'steps' => 'nullable|string',
            'benefit' => 'nullable|string',
            'category' => 'sometimes|string',
            'age_group' => 'sometimes|string',
            'difficulty' => 'sometimes|integer|min:1|max:5',
            'duration' => 'sometimes|integer|min:1',
            'repetitions' => 'sometimes|integer|min:1',
            'video_url' => 'nullable|url',
        ]);

        $exercise->update($request->only(['category', 'age_group', 'difficulty', 'duration', 'repetitions', 'video_url']));

        $locale = $request->header('Accept-Language', 'uk');
        $translation = $exercise->translations()->firstOrNew(['locale' => $locale]);
        $translation->fill($request->only(['title', 'description', 'steps', 'benefit']));
        $translation->save();

        return response()->json(['id' => $exercise->id]);
    }

    public function destroy($id)
    {
        Exercise::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
