<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255|unique:articles,title',
            'category'     => 'required|string|max:255',
            'read_time'    => 'required|integer|min:1',
            'content'      => 'required',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'is_published' => 'boolean'
        ], [
            'title.unique' => 'Judul artikel ini sudah pernah digunakan, silakan cari judul lain.'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);
        $data['is_published'] = $request->has('is_published');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
                         ->with('success', 'Berhasil! Artikel baru telah ditambahkan.');
    }

    // BEST PRACTICE: Tetap gunakan Object Article (Otomatis dicari berdasarkan Slug)
    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    // BEST PRACTICE: Tetap gunakan Object Article
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'        => 'required|string|max:255|unique:articles,title,' . $article->id,
            'category'     => 'required|string|max:255',
            'read_time'    => 'required|integer|min:1',
            'content'      => 'required',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);
        $data['is_published'] = $request->has('is_published');

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
                         ->with('success', 'Berhasil! Artikel telah diperbarui.');
    }

    // BEST PRACTICE: Tetap gunakan Object Article
    public function destroy(Article $article)
    {
        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
                         ->with('success', 'Artikel berhasil dihapus permanen.');
    }
}