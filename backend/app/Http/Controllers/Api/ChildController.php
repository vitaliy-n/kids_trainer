<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Child;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            $request->user()->children()->orderBy('is_active', 'desc')->orderBy('birth_date')->get()
        );
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->children()->count() >= 5) {
            return response()->json(['message' => 'Максимум 5 дітей на акаунт'], 422);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'avatar' => 'nullable|string|max:10',
            'notes' => 'nullable|string|max:1000',
        ]);

        $data['user_id'] = $user->id;
        $data['is_active'] = $user->children()->count() === 0;

        $child = Child::create($data);

        return response()->json($child, 201);
    }

    public function show(Request $request, $id)
    {
        $child = $request->user()->children()->findOrFail($id);
        return response()->json($child);
    }

    public function update(Request $request, $id)
    {
        $child = $request->user()->children()->findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'birth_date' => 'sometimes|date|before:today',
            'avatar' => 'nullable|string|max:10',
            'notes' => 'nullable|string|max:1000',
        ]);

        $child->update($data);
        return response()->json($child->fresh());
    }

    public function destroy(Request $request, $id)
    {
        $child = $request->user()->children()->findOrFail($id);
        $wasActive = $child->is_active;
        $child->delete();

        if ($wasActive) {
            $next = $request->user()->children()->first();
            if ($next) {
                $next->update(['is_active' => true]);
            }
        }

        return response()->json(['message' => 'Deleted']);
    }

    public function activate(Request $request, $id)
    {
        $user = $request->user();
        $child = $user->children()->findOrFail($id);

        $user->children()->update(['is_active' => false]);
        $child->update(['is_active' => true]);

        return response()->json($child->fresh());
    }
}
