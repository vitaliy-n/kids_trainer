<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChecklistItem;
use App\Models\DevelopmentChecklist;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    public function index()
    {
        return response()->json(
            ChecklistItem::with('translations')->get()->map(fn ($item) => [
                'id' => $item->id,
                'description' => $item->translate(app()->getLocale())?->description ?? '',
                'category' => $item->category,
                'age_group' => $item->age_group,
            ])
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'description' => 'required|string',
            'category' => 'required|string',
            'age_group' => 'required|string',
        ]);

        $locale = $request->header('Accept-Language', 'uk');

        $checklist = DevelopmentChecklist::firstOrCreate([
            'age_group' => $data['age_group'],
            'category' => $data['category'],
        ]);

        $item = ChecklistItem::create([
            'checklist_id' => $checklist->id,
            'category' => $data['category'],
            'age_group' => $data['age_group'],
        ]);

        $item->translations()->create([
            'locale' => $locale,
            'description' => $data['description'],
        ]);

        return response()->json(['id' => $item->id], 201);
    }

    public function show($id)
    {
        return response()->json(ChecklistItem::with('translations')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $item = ChecklistItem::findOrFail($id);

        $item->update($request->only(['category', 'age_group', 'sort_order']));

        $locale = $request->header('Accept-Language', 'uk');
        $translation = $item->translations()->firstOrNew(['locale' => $locale]);
        $translation->fill($request->only(['description']));
        $translation->save();

        return response()->json(['id' => $item->id]);
    }

    public function destroy($id)
    {
        ChecklistItem::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
