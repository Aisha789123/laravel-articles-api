<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // GET /api/articles
    public function index()
    {
        return response()->json(Article::all(), 200);
    }

    // GET /api/articles/{article}
    // Route model binding finds the article, or returns 404 automatically
    public function show(Article $article)
    {
        return response()->json($article, 200);
    }

    // POST /api/articles
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $article = Article::create($data);

        return response()->json($article, 201);
    }

    // PUT /api/articles/{article}
    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $article->update($data);

        return response()->json($article, 200);
    }

    // DELETE /api/articles/{article}
    public function delete(Article $article)
    {
        $article->delete();

        return response()->json(null, 204);
    }
}
