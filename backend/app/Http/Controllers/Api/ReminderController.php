<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        $reminders = $request->user()->reminders()->with('child')->get();

        return response()->json($reminders->map(fn ($r) => [
            'id' => $r->id,
            'child_id' => $r->child_id,
            'child_name' => $r->child?->name,
            'enabled' => $r->enabled,
            'time' => $r->time,
            'frequency' => $r->frequency,
            'days_of_week' => $r->days_of_week,
            'exercise_categories' => $r->exercise_categories,
            'message' => $r->message,
        ]));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'child_id' => 'nullable|exists:children,id',
            'enabled' => 'boolean',
            'time' => 'required|string',
            'frequency' => 'nullable|string',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => 'string|in:mon,tue,wed,thu,fri,sat,sun',
            'exercise_categories' => 'nullable|array',
            'exercise_categories.*' => 'string',
            'message' => 'nullable|string|max:500',
        ]);

        if (!empty($data['child_id'])) {
            $child = $user->children()->find($data['child_id']);
            if (!$child) {
                return response()->json(['message' => 'Child not found'], 404);
            }
        }

        $data['user_id'] = $user->id;
        $reminder = Reminder::create($data);

        return response()->json($reminder, 201);
    }

    public function update(Request $request, $id)
    {
        $reminder = $request->user()->reminders()->findOrFail($id);

        $data = $request->validate([
            'child_id' => 'nullable|exists:children,id',
            'enabled' => 'boolean',
            'time' => 'sometimes|string',
            'frequency' => 'nullable|string',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => 'string|in:mon,tue,wed,thu,fri,sat,sun',
            'exercise_categories' => 'nullable|array',
            'exercise_categories.*' => 'string',
            'message' => 'nullable|string|max:500',
        ]);

        $reminder->update($data);
        return response()->json($reminder->fresh());
    }

    public function destroy(Request $request, $id)
    {
        $reminder = $request->user()->reminders()->findOrFail($id);
        $reminder->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function toggle(Request $request, $id)
    {
        $reminder = $request->user()->reminders()->findOrFail($id);
        $reminder->update(['enabled' => !$reminder->enabled]);
        return response()->json(['enabled' => $reminder->enabled]);
    }
}
