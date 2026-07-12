<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DevelopmentPlan;
use App\Models\Exercise;
use App\Models\PlanDay;
use App\Models\ScheduledExercise;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DevelopmentPlanController extends Controller
{
    public function templates()
    {
        $locale = app()->getLocale();

        $templates = DevelopmentPlan::where('is_template', true)->with('days.exercises')->get();

        return response()->json($templates->map(function ($t) use ($locale) {
            return [
                'id' => $t->id,
                'title' => $t->title,
                'description' => $t->description,
                'categories' => $t->categories,
                'age_group' => $t->age_group,
                'weeks' => $t->weeks,
                'total_days' => $t->days->count(),
                'total_exercises' => $t->days->sum(fn ($d) => $d->exercises->count()),
            ];
        }));
    }

    public function index(Request $request)
    {
        $childId = $request->get('child_id');
        $user = $request->user();

        $child = $childId ? $user->children()->findOrFail($childId) : $user->activeChild;

        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $plans = $child->developmentPlans()->with('days.exercises.translations')->get();

        return response()->json($plans->map(fn ($p) => $this->formatPlan($p)));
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categories' => 'required|array|min:1',
            'categories.*' => 'string|in:motor,coordination,neuro,sensory,speech,cognitive,social,massage',
            'weeks' => 'required|integer|min:1|max:12',
            'start_date' => 'nullable|date',
            'template_id' => 'nullable|exists:development_plans,id',
        ]);

        $startDate = isset($data['start_date']) ? Carbon::parse($data['start_date']) : now();
        $endDate = $startDate->copy()->addWeeks($data['weeks']);

        $plan = DevelopmentPlan::create([
            'child_id' => $child->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'categories' => $data['categories'],
            'age_group' => $child->age_group,
            'weeks' => $data['weeks'],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
            'is_template' => false,
        ]);

        if (!empty($data['template_id'])) {
            $this->copyDaysFromTemplate($plan, $data['template_id'], $startDate);
        } else {
            $this->generateDays($plan, $data['categories'], $child->age_group, $startDate);
        }

        return response()->json($this->formatPlan($plan->fresh('days.exercises.translations')), 201);
    }

    public function show(Request $request, $id)
    {
        $plan = $this->findPlanForUser($request->user(), $id);
        $plan->load('days.exercises.translations');

        return response()->json($this->formatPlan($plan, true));
    }

    public function update(Request $request, $id)
    {
        $plan = $this->findPlanForUser($request->user(), $id);

        $data = $request->validate([
            'status' => 'sometimes|in:draft,active,completed,paused',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $plan->update($data);
        return response()->json($plan->fresh());
    }

    public function destroy(Request $request, $id)
    {
        $plan = $this->findPlanForUser($request->user(), $id);
        $plan->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function markDayComplete(Request $request, $planId, $dayId)
    {
        $plan = $this->findPlanForUser($request->user(), $planId);
        $day = $plan->days()->findOrFail($dayId);

        $day->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        $day->exercises()->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        $this->checkPlanCompletion($plan);

        return response()->json(['message' => 'Day completed', 'is_completed' => true]);
    }

    public function markExerciseComplete(Request $request, $planId, $dayId, $exerciseId)
    {
        $plan = $this->findPlanForUser($request->user(), $planId);
        $day = $plan->days()->findOrFail($dayId);

        $day->exercises()->updateExistingPivot($exerciseId, [
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        $allDone = $day->exercises()->wherePivot('is_completed', false)->count() === 0;
        if ($allDone) {
            $day->update(['is_completed' => true, 'completed_at' => now()]);
        }

        $this->checkPlanCompletion($plan);

        return response()->json(['is_completed' => true, 'day_completed' => $allDone]);
    }

    public function progress(Request $request, $id)
    {
        $plan = $this->findPlanForUser($request->user(), $id);
        $plan->load('days.exercises');

        $totalDays = $plan->days->count();
        $completedDays = $plan->days->where('is_completed', true)->count();
        $totalExercises = $plan->days->sum(fn ($d) => $d->exercises->count());
        $completedExercises = $plan->days->sum(fn ($d) => $d->exercises->where('pivot.is_completed', true)->count());

        $currentWeek = $plan->days->where('is_completed', false)->first()?->week_number ?? $plan->weeks;

        return response()->json([
            'total_days' => $totalDays,
            'completed_days' => $completedDays,
            'total_exercises' => $totalExercises,
            'completed_exercises' => $completedExercises,
            'progress_percent' => $totalDays > 0 ? round($completedDays / $totalDays * 100) : 0,
            'current_week' => $currentWeek,
            'status' => $plan->status,
        ]);
    }

    private function findPlanForUser($user, $id): DevelopmentPlan
    {
        $childIds = $user->children()->pluck('id');
        return DevelopmentPlan::whereIn('child_id', $childIds)->findOrFail($id);
    }

    private function generateDays(DevelopmentPlan $plan, array $categories, string $ageGroup, Carbon $startDate): void
    {
        $exercises = Exercise::where('age_group', $ageGroup)
            ->whereIn('category', $categories)
            ->where('is_active', true)
            ->inRandomOrder()
            ->get();

        if ($exercises->isEmpty()) {
            $exercises = Exercise::where('age_group', $ageGroup)
                ->where('is_active', true)
                ->inRandomOrder()
                ->get();
        }

        $exPerDay = 4;
        $dayOffset = 0;

        for ($week = 1; $week <= $plan->weeks; $week++) {
            for ($day = 1; $day <= 7; $day++) {
                $date = $startDate->copy()->addDays($dayOffset);

                $planDay = PlanDay::create([
                    'development_plan_id' => $plan->id,
                    'week_number' => $week,
                    'day_number' => $day,
                    'planned_date' => $date,
                ]);

                $dayExercises = $exercises->slice(($dayOffset * $exPerDay) % $exercises->count(), $exPerDay);
                if ($dayExercises->count() < $exPerDay) {
                    $dayExercises = $exercises->random($exPerDay);
                }

                foreach ($dayExercises as $i => $ex) {
                    $planDay->exercises()->attach($ex->id, [
                        'order' => $i + 1,
                    ]);
                    ScheduledExercise::create([
                        'child_id' => $plan->child_id,
                        'exercise_id' => $ex->id,
                        'scheduled_date' => $date->format('Y-m-d'),
                        'duration_minutes' => $ex->duration ?? 5,
                    ]);
                }

                $dayOffset++;
            }
        }
    }

    private function copyDaysFromTemplate(DevelopmentPlan $plan, int $templateId, Carbon $startDate): void
    {
        $template = DevelopmentPlan::with('days.exercises')->findOrFail($templateId);

        $dayOffset = 0;
        foreach ($template->days as $tDay) {
            $date = $startDate->copy()->addDays($dayOffset);

            $planDay = PlanDay::create([
                'development_plan_id' => $plan->id,
                'week_number' => $tDay->week_number,
                'day_number' => $tDay->day_number,
                'planned_date' => $date,
            ]);

            foreach ($tDay->exercises as $ex) {
                $planDay->exercises()->attach($ex->id, [
                    'order' => $ex->pivot->order,
                ]);
                ScheduledExercise::create([
                    'child_id' => $plan->child_id,
                    'exercise_id' => $ex->id,
                    'scheduled_date' => $date->format('Y-m-d'),
                    'duration_minutes' => $ex->duration ?? 5,
                ]);
            }

            $dayOffset++;
        }
    }

    private function checkPlanCompletion(DevelopmentPlan $plan): void
    {
        $incomplete = $plan->days()->where('is_completed', false)->count();
        if ($incomplete === 0) {
            $plan->update(['status' => 'completed', 'end_date' => now()]);
        }
    }

    private function formatPlan(DevelopmentPlan $plan, bool $detailed = false): array
    {
        $data = [
            'id' => $plan->id,
            'title' => $plan->title,
            'description' => $plan->description,
            'categories' => $plan->categories,
            'age_group' => $plan->age_group,
            'weeks' => $plan->weeks,
            'start_date' => $plan->start_date?->format('Y-m-d'),
            'end_date' => $plan->end_date?->format('Y-m-d'),
            'status' => $plan->status,
            'is_template' => $plan->is_template,
        ];

        if ($detailed) {
            $data['days'] = $plan->days->map(fn ($day) => [
                'id' => $day->id,
                'week_number' => $day->week_number,
                'day_number' => $day->day_number,
                'planned_date' => $day->planned_date?->format('Y-m-d'),
                'is_completed' => $day->is_completed,
                'exercises' => $day->exercises->map(fn ($ex) => [
                    'id' => $ex->id,
                    'title' => $ex->translate(app()->getLocale(), true)?->title ?? '',
                    'category' => $ex->category,
                    'duration' => $ex->duration,
                    'is_completed' => $ex->pivot->is_completed,
                ]),
            ]);
        }

        return $data;
    }
}
