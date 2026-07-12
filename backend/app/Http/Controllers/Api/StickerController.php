<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sticker;
use Illuminate\Http\Request;

class StickerController extends Controller
{
    public function index(Request $request)
    {
        $locale = app()->getLocale();

        $stickers = $request->user()->stickers()->with('translations')->get();
        $allStickers = Sticker::with('translations')->get();
        $earnedIds = $stickers->pluck('id')->toArray();

        return response()->json(
            $allStickers->map(fn ($sticker) => [
                'id' => $sticker->id,
                'name' => $sticker->translate($locale, true)?->name ?? '',
                'icon' => $sticker->icon,
                'condition' => $sticker->condition,
                'earned' => in_array($sticker->id, $earnedIds),
            ])
        );
    }
}
