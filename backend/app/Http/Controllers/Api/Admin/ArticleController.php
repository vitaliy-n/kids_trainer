<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        return response()->json(
            Article::with('translations')->get()->map(fn ($a) => [
                'id' => $a->id,
                'title' => $a->translate(app()->getLocale())?->title ?? '',
                'category' => $a->category,
                'age_group' => $a->age_group,
                'is_published' => $a->is_published,
            ])
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'category' => 'nullable|string',
            'age_group' => 'nullable|string',
        ]);

        $locale = $request->header('Accept-Language', 'uk');

        $article = Article::create([
            'category' => $data['category'] ?? null,
            'age_group' => $data['age_group'] ?? null,
            'is_published' => true,
            'author_id' => $request->user()->id,
        ]);

        $article->translations()->create([
            'locale' => $locale,
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'] ?? null,
        ]);

        return response()->json(['id' => $article->id], 201);
    }

    public function show($id)
    {
        return response()->json(Article::with('translations')->findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);

        $article->update($request->only(['category', 'age_group', 'is_published']));

        $locale = $request->header('Accept-Language', 'uk');
        $translation = $article->translations()->firstOrNew(['locale' => $locale]);
        $translation->fill($request->only(['title', 'excerpt', 'content']));
        $translation->save();

        return response()->json(['id' => $article->id]);
    }

    public function destroy($id)
    {
        Article::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
