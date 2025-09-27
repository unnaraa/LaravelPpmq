<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserArticleController extends Controller
{
    // LIST
    public function index(Request $request, string $slug)
{
    // Menggunakan scope 'forMe' untuk memfilter artikel milik user
    $articles = Article::forMe()
        ->select('id','title','status','likes_count','shares_count','updated_at','thumbnail','topic_name')
        ->latest('updated_at')
        ->paginate(10)
        ->withQueryString();


    // Mengarahkan ke tampilan artikel milik user dengan slug
    return view('admin.users.articles.index', compact('articles', 'slug'));
}


    // FORM TAMBAH
    public function create(string $slug)
    {
        $topics = Topic::all(); 
        return view('admin.users.articles.create', compact('slug', 'topics'));
    }

    // SIMPAN
    public function store(Request $request, string $slug)
    {
        $data = $request->validate([
        'title'      => ['required','string','max:200'],
        'excerpt'    => ['nullable','string','max:500'],
        'body'       => ['required','string'],
        'status'     => ['required','in:draft,published'],
        'thumbnail'  => ['nullable','image','max:3072'],
        'topic_name' => ['required', 'string'],
    ]);

        $user = $request->user();
        $articleSlug = $this->uniqueSlug($data['title'], $user->publisher_slug);

        $path = null;
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('article-thumbs', 'public');
            $data['thumbnail'] = $path;
        }

        Article::create([
            'user_id'        => $user->id,
            'publisher_slug' => $user->publisher_slug,
            'title'          => $data['title'],
            'slug'           => $articleSlug,
            'excerpt'        => $data['excerpt'] ?? null,
            'body'           => $data['body'],
            'thumbnail'      => $path,
            'status'         => $data['status'],
            'topic_name'     => $data['topic_name'],  
            'published_at'   => $data['status'] === 'published' ? now() : null,
        ]);

        // Redirect setelah berhasil menyimpan artikel
        return redirect()
            ->route('user.articles.index.slug', ['slug' => $user->publisher_slug])
            ->with('ok', 'Artikel berhasil dibuat.');
    }

    // Menampilkan form edit artikel
    public function edit($slug, $id)
    {
        $article = Article::findOrFail($id);
        $topics = Topic::all(); 
        return view('admin.users.articles.edit', compact('article', 'topics', 'slug'));
    }

    // Mengupdate artikel
    public function update(Request $request, $slug, $id)
    {
        $data = $request->validate([
            'title'     => ['required','string','max:200'],
            'excerpt'   => ['nullable','string','max:500'],
            'body'      => ['required','string'],
            'status'    => ['required','in:draft,published'],
            'thumbnail' => ['nullable','image','max:3072'],
            'topic_name'  => ['required', 'string'],  
        ]);

        $article = Article::findOrFail($id);
        $article->update($data);

        // Jika ada thumbnail baru
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('article-thumbs', 'public');
            $article->thumbnail = $path;
        }

        $article->save();

        return redirect()->route('user.articles.index.slug', ['slug' => $slug])
                         ->with('ok', 'Artikel berhasil diperbarui.');
    }

    // Menghapus artikel
    public function destroy($slug, $id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect()->route('user.articles.index.slug', ['slug' => $slug])
                         ->with('ok', 'Artikel berhasil dihapus.');
    }

    private function uniqueSlug(string $title, string $publisherSlug): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base; $i = 1;

        while (
            \App\Models\Article::where('publisher_slug', $publisherSlug)
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }
}
