<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $locale = app()->getLocale();

        $query = Article::with('translations')->published();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('age_group')) {
            $query->where('age_group', $request->age_group);
        }

        if ($request->has('q')) {
            $query->whereHas('translations', function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->q}%")
                  ->orWhere('content', 'like', "%{$request->q}%");
            });
        }

        $articles = $query->latest()->get();

        return response()->json(
            $articles->map(fn ($a) => $this->formatArticle($a, $locale))
        );
    }

    public function show(Request $request, $id)
    {
        $locale = app()->getLocale();

        $article = Article::with('translations')->published()->findOrFail($id);

        return response()->json($this->formatArticle($article, $locale, true));
    }

    private function formatArticle(Article $article, string $locale, bool $detailed = false): array
    {
        $translation = $article->translate($locale, true);

        $data = [
            'id' => $article->id,
            'title' => $translation?->title ?? '',
            'category' => $article->category,
            'age_group' => $article->age_group,
        ];

        if ($detailed) {
            $data['excerpt'] = $translation?->excerpt ?? '';
            $data['content'] = $translation?->content ?? '';
        } else {
            $data['excerpt'] = $translation?->excerpt ?? '';
        }

        return $data;
    }
}
