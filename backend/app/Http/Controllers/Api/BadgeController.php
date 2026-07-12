<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function index(Request $request)
    {
        $locale = app()->getLocale();

        $badges = $request->user()->badges()->with('translations')->get();

        $allBadges = \App\Models\Badge::with('translations')->get();
        $earnedIds = $badges->pluck('id')->toArray();

        return response()->json(
            $allBadges->map(fn ($badge) => [
                'id' => $badge->id,
                'name' => $badge->translate($locale, true)?->name ?? '',
                'icon' => $badge->icon,
                'condition' => $badge->condition,
                'type' => $badge->type,
                'earned' => in_array($badge->id, $earnedIds),
            ])
        );
    }
}
