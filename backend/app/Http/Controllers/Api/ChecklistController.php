<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentChecklist;
use App\Models\ChecklistItem;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    public function index(Request $request)
    {
        $child = $this->getChild($request);
        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $locale = app()->getLocale();

        $checklists = DevelopmentChecklist::where('age_group', $child->age_group)->get();

        $result = [];
        foreach ($checklists as $checklist) {
            $items = $checklist->items()->with('translations')->get();

            $itemsData = $items->map(function ($item) use ($locale, $child) {
                $childItem = $child->checklistItems()->where('checklist_item_id', $item->id)->first();
                return [
                    'id' => $item->id,
                    'title' => $item->translate($locale, true)?->title ?? '',
                    'achieved' => $childItem !== null,
                    'achieved_at' => $childItem?->pivot->achieved_at,
                ];
            });

            $result[] = [
                'id' => $checklist->id,
                'age_group' => $checklist->age_group,
                'category' => $checklist->category,
                'items' => $itemsData,
            ];
        }

        return response()->json($result);
    }

    public function toggle(Request $request, $itemId)
    {
        $child = $this->getChild($request);
        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $item = ChecklistItem::findOrFail($itemId);

        $existing = $child->checklistItems()->where('checklist_item_id', $item->id)->first();

        if ($existing) {
            $child->checklistItems()->detach($item->id);
            return response()->json(['achieved' => false]);
        }

        $child->checklistItems()->attach($item->id, ['achieved_at' => now()]);
        return response()->json(['achieved' => true, 'achieved_at' => now()]);
    }

    private function getChild(Request $request)
    {
        $user = $request->user();
        $childId = $request->get('child_id');
        return $childId ? $user->children()->find($childId) : $user->activeChild;
    }
}
