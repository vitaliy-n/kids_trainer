<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::with('translations', 'exercises.translations')
            ->where('is_active', true);

        if ($request->has('age_group')) {
            $query->where('age_group', $request->age_group);
        }

        $locale = app()->getLocale();

        return response()->json(
            $query->get()->map(fn ($p) => $this->formatProgram($p, $locale))
        );
    }

    public function show(Request $request, $id)
    {
        $program = Program::with('translations', 'exercises.translations')
            ->where('is_active', true)
            ->findOrFail($id);

        $locale = app()->getLocale();

        return response()->json($this->formatProgram($program, $locale, true));
    }

    private function formatProgram(Program $program, string $locale, bool $withExercises = false): array
    {
        $translation = $program->translate($locale, true);

        $data = [
            'id' => $program->id,
            'title' => $translation?->title ?? '',
            'description' => $translation?->description ?? '',
            'age_group' => $program->age_group,
            'categories' => $program->exercises->pluck('category')->unique()->values()->toArray(),
        ];

        if ($withExercises) {
            $data['exercises'] = $program->exercises->map(fn ($ex) => [
                'id' => $ex->id,
                'title' => $ex->translate($locale, true)?->title ?? '',
                'category' => $ex->category,
                'duration' => $ex->duration,
                'repetitions' => $ex->repetitions,
            ])->toArray();
        }

        return $data;
    }
}
