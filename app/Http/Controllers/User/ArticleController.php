<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil daftar kategori unik dari artikel yang sudah di-publish
        $categories = Article::where('is_published', true)
                             ->select('category')
                             ->distinct()
                             ->pluck('category');

        // 2. Siapkan Query dasar
        $query = Article::where('is_published', true);

        // 3. Logika Filter Pencarian (Search)
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        // 4. Logika Filter Kategori (Badge)
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 5. Eksekusi Query dengan Pagination (tambahkan withQueryString agar paginasi tidak mereset filter)
        $articles = $query->latest()->paginate(9)->withQueryString();

        return view('user.articles.index', compact('articles', 'categories'));
    }

    public function show(Article $article)
    {
        if (!$article->is_published) {
            abort(404);
        }

        $relatedArticles = Article::where('is_published', true)
                                  ->where('id', '!=', $article->id)
                                  ->where('category', $article->category) // Rekomendasi berdasarkan kategori yang sama
                                  ->inRandomOrder()
                                  ->take(3)
                                  ->get();

        return view('user.articles.show', compact('article', 'relatedArticles'));
    }
}