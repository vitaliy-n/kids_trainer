<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        return response()->json(
            Program::with('translations')->get()->map(fn ($p) => [
                'id' => $p->id,
                'title' => $p->translate(app()->getLocale())?->title ?? '',
                'description' => $p->translate(app()->getLocale())?->description ?? '',
                'age_group' => $p->age_group,
                'is_active' => $p->is_active,
            ])
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'age_group' => 'required|string',
        ]);

        $locale = $request->header('Accept-Language', 'uk');

        $program = Program::create($request->only(['age_group']));
        $program->translations()->create([
            'locale' => $locale,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        return response()->json(['id' => $program->id], 201);
    }

    public function show($id)
    {
        return response()->json(Program::with('translations', 'exercises.translations')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $program = Program::findOrFail($id);

        $program->update($request->only(['age_group', 'is_active']));

        $locale = $request->header('Accept-Language', 'uk');
        $translation = $program->translations()->firstOrNew(['locale' => $locale]);
        $translation->fill($request->only(['title', 'description']));
        $translation->save();

        return response()->json(['id' => $program->id]);
    }

    public function destroy($id)
    {
        Program::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
