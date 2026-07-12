<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExerciseLog;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    public function index(Request $request)
    {
        $child = $this->getChild($request);
        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $logs = $child->exerciseLogs()->with('exercise.translations')->orderBy('date', 'desc')->get();

        $totalExercises = $logs->count();
        $totalMinutes = $logs->sum('duration');
        $streak = $this->calculateStreak($logs);
        $thisWeek = $logs->filter(fn ($l) => $l->date >= now()->startOfWeek())->count();
        $thisWeekMinutes = $logs->filter(fn ($l) => $l->date >= now()->startOfWeek())->sum('duration');

        $byCategory = $logs->groupBy(fn ($l) => $l->exercise->category)
            ->map(fn ($group) => ['count' => $group->count(), 'minutes' => $group->sum('duration')]);

        return response()->json([
            'total_exercises' => $totalExercises,
            'total_minutes' => $totalMinutes,
            'streak' => $streak,
            'this_week' => ['count' => $thisWeek, 'minutes' => $thisWeekMinutes],
            'by_category' => $byCategory,
        ]);
    }

    public function calendar(Request $request)
    {
        $child = $this->getChild($request);
        if (!$child) {
            return response()->json(['message' => 'No child profile found'], 404);
        }

        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $logs = $child->exerciseLogs()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->get()
            ->groupBy(fn ($l) => $l->date->format('Y-m-d'));

        $daysInMonth = now()->setYear($year)->setMonth($month)->daysInMonth;
        $calendar = [];

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $date = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $count = $logs->get($date)?->count() ?? 0;
            $calendar[] = [
                'date' => $date,
                'count' => $count,
                'level' => $count === 0 ? 0 : min(4, ceil($count / 2)),
            ];
        }

        return response()->json($calendar);
    }

    private function getChild(Request $request)
    {
        $user = $request->user();
        $childId = $request->get('child_id');
        return $childId ? $user->children()->find($childId) : $user->activeChild;
    }

    private function calculateStreak($logs): int
    {
        if ($logs->isEmpty()) return 0;

        $dates = $logs->pluck('date')->unique()->sort()->values();
        $streak = 0;
        $today = now()->startOfDay();

        for ($i = $dates->count() - 1; $i >= 0; $i--) {
            $expected = $today->copy()->subDays($streak);
            if ($dates[$i]->isSameDay($expected)) {
                $streak++;
            } else {
                break;
            }
        }

        return $streak;
    }
}
