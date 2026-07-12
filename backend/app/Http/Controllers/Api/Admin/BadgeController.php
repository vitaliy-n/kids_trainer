<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index()
    {
        return response()->json(
            Badge::with('translations')->get()->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->translate(app()->getLocale())?->name ?? '',
                'icon' => $b->icon,
                'condition' => $b->condition,
                'type' => $b->type,
            ])
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'icon' => 'nullable|string',
            'condition' => 'nullable|string',
            'type' => 'sometimes|string|in:badge,sticker',
        ]);

        $locale = $request->header('Accept-Language', 'uk');

        $badge = Badge::create($request->only(['icon', 'condition', 'type']));
        $badge->translations()->create([
            'locale' => $locale,
            'name' => $data['name'],
        ]);

        return response()->json(['id' => $badge->id], 201);
    }

    public function show($id)
    {
        return response()->json(Badge::with('translations')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $badge = Badge::findOrFail($id);

        $badge->update($request->only(['icon', 'condition', 'type']));

        $locale = $request->header('Accept-Language', 'uk');
        $translation = $badge->translations()->firstOrNew(['locale' => $locale]);
        $translation->fill($request->only(['name']));
        $translation->save();

        return response()->json(['id' => $badge->id]);
    }

    public function destroy($id)
    {
        Badge::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
