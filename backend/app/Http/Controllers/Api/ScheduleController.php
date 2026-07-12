<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\ScheduledExercise;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $childId = $request->get('child_id');
        $child = $childId ? $user->children()->findOrFail($childId) : $user->activeChild;

        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $weekStart = $request->get('week_start', Carbon::now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
        $start = Carbon::parse($weekStart);
        $end = $start->copy()->addDays(7);

        $items = ScheduledExercise::where('child_id', $child->id)
            ->whereBetween('scheduled_date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->with('exercise.translations')
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->get();

        return response()->json($items->map(fn ($item) => $this->formatItem($item)));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $childId = $request->get('child_id');
        $child = $childId ? $user->children()->findOrFail($childId) : $user->activeChild;

        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $data = $request->validate([
            'exercise_id' => 'nullable|exists:exercises,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'nullable|date_format:H:i',
            'duration_minutes' => 'integer|min:1|max:180',
            'notes' => 'nullable|string|max:1000',
            'recurrence' => 'in:none,daily,weekly',
            'recurrence_end_date' => 'nullable|date|after:scheduled_date',
            'custom_title' => 'nullable|string|max:255',
            'custom_description' => 'nullable|string|max:2000',
            'reminder_enabled' => 'boolean',
        ]);

        $recurrence = $data['recurrence'] ?? 'none';
        $startDate = Carbon::parse($data['scheduled_date']);
        $endDate = isset($data['recurrence_end_date']) ? Carbon::parse($data['recurrence_end_date']) : null;

        $created = [];

        if ($recurrence === 'none') {
            $created[] = $this->createScheduled($child->id, $data, $startDate);
        } else {
            $maxDays = 90;
            $step = $recurrence === 'daily' ? 1 : 7;
            $current = $startDate->copy();
            $count = 0;

            while ($count < $maxDays && (!$endDate || $current <= $endDate)) {
                $created[] = $this->createScheduled($child->id, $data, $current);
                $current->addDays($step);
                $count++;
            }
        }

        return response()->json(
            count($created) === 1 ? $this->formatItem($created[0]) : $created->map(fn ($i) => $this->formatItem($i)),
            201
        );
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        $item = $this->findScheduledForUser($user, $id);

        $data = $request->validate([
            'scheduled_date' => 'sometimes|date',
            'scheduled_time' => 'nullable|date_format:H:i',
            'duration_minutes' => 'sometimes|integer|min:1|max:180',
            'notes' => 'nullable|string|max:1000',
            'custom_title' => 'nullable|string|max:255',
            'custom_description' => 'nullable|string|max:2000',
        ]);

        $item->update($data);
        return response()->json($this->formatItem($item->fresh()));
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $item = $this->findScheduledForUser($user, $id);
        $item->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function complete(Request $request, $id)
    {
        $user = $request->user();
        $item = $this->findScheduledForUser($user, $id);

        $item->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        if ($item->exercise_id) {
            \App\Models\ExerciseLog::create([
                'child_id' => $item->child_id,
                'exercise_id' => $item->exercise_id,
                'duration_minutes' => $item->duration_minutes,
            ]);
        }

        return response()->json(['is_completed' => true]);
    }

    private function createScheduled(int $childId, array $data, Carbon $date): ScheduledExercise
    {
        return ScheduledExercise::create([
            'child_id' => $childId,
            'exercise_id' => $data['exercise_id'] ?? null,
            'scheduled_date' => $date->format('Y-m-d'),
            'scheduled_time' => $data['scheduled_time'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? 5,
            'notes' => $data['notes'] ?? null,
            'recurrence' => 'none',
            'custom_title' => $data['custom_title'] ?? null,
            'custom_description' => $data['custom_description'] ?? null,
        ]);
    }

    private function findScheduledForUser($user, $id): ScheduledExercise
    {
        $childIds = $user->children()->pluck('id');
        return ScheduledExercise::whereIn('child_id', $childIds)->findOrFail($id);
    }

    private function formatItem(ScheduledExercise $item): array
    {
        $locale = app()->getLocale();

        return [
            'id' => $item->id,
            'child_id' => $item->child_id,
            'exercise_id' => $item->exercise_id,
            'scheduled_date' => $item->scheduled_date->format('Y-m-d'),
            'scheduled_time' => $item->scheduled_time?->format('H:i'),
            'duration_minutes' => $item->duration_minutes,
            'is_completed' => $item->is_completed,
            'notes' => $item->notes,
            'custom_title' => $item->custom_title,
            'custom_description' => $item->custom_description,
            'title' => $item->custom_title ?? $item->exercise?->translate($locale, true)?->title ?? '',
            'category' => $item->exercise?->category,
            'color' => $this->categoryColor($item->exercise?->category),
        ];
    }

    private function categoryColor(?string $category): string
    {
        return match ($category) {
            'motor' => '#1867C0',
            'coordination' => '#00897B',
            'neuro' => '#7B1FA2',
            'sensory' => '#EF6C00',
            'speech' => '#C62828',
            'cognitive' => '#283593',
            'social' => '#AD1457',
            'massage' => '#558B2F',
            default => '#757575',
        };
    }
}
