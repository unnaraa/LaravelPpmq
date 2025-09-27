<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminArticleController extends Controller
{
    // LIST + filter scope (& optional search ?q=)
    public function index(Request $r)
    {
        $scope = $r->query('scope', 'active');
        $q = trim((string) $r->query('q', ''));

        $builder = Article::with('user');

        if ($scope === 'trash') {
            $builder->onlyTrashed();
        } elseif ($scope === 'all') {
            $builder->withTrashed();
        }

        if ($q !== '') {
            $builder->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('body', 'like', "%{$q}%")
                  ->orWhere('topic_name', 'like', "%{$q}%"); // ← FIX: pakai topic_name
            });
        }

        $articles = $builder->orderByDesc('updated_at')
                            ->paginate(10)
                            ->withQueryString();

        return view('admin.articles.index', compact('articles','scope'));
    }

    // FORM BUAT
    public function create()
    {
        $authors = User::where('role', 'user')
            ->select('id','name','email')
            ->orderBy('name')
            ->get();

        return view('admin.articles.create', compact('authors'));
    }

    // SIMPAN BARU
    public function store(Request $r)
    {
        $data = $r->validate([
            'title'        => ['required','string','max:200'],
            'body'         => ['required','string'],
            'status'       => ['required','in:draft,published'],
            'topic_label'  => ['nullable','string','max:100'],   // kita map ke topic_name di bawah
            'author_id'    => ['nullable','exists:users,id'],
            'thumbnail'    => ['nullable','image','max:4096'],
        ]);

        // upload thumbnail
        if ($r->hasFile('thumbnail')) {
            $data['thumbnail'] = $r->file('thumbnail')->store('thumbnails', 'public');
        }

        // set penulis (author jika dipilih; kalau tidak, admin yang login)
        $data['user_id'] = $r->filled('author_id') ? (int) $r->input('author_id') : Auth::id();
        unset($data['author_id']);

        // map topic_label -> topic_name (opsional, supaya Blade lama tetap kompatibel)
        if (array_key_exists('topic_label', $data)) {
            $data['topic_name'] = $data['topic_label'] ?: null;
            unset($data['topic_label']);
        }

        // wajib isi publisher_slug: ambil dari user penulis
        $author = User::findOrFail($data['user_id']);
        $author->ensurePublisherSlug(true); // method ada di Model User-mu
        $data['publisher_slug'] = $author->publisher_slug;

        $article = Article::create($data);

        return redirect()->route('admin.artikel.show', $article->id)->with('ok', 'Artikel berhasil dibuat.');
    }

    // DETAIL
    public function show($id)
    {
        $article = Article::withTrashed()
            ->with(['user','topic'])
            ->findOrFail($id);

        return view('admin.articles.show', compact('article'));
    }

    // FORM EDIT
    public function edit($id)
    {
        $article = Article::withTrashed()->findOrFail($id);
        $authors = User::where('role','user')->select('id','name','email')->orderBy('name')->get();

        return view('admin.articles.edit', compact('article','authors'));
    }

    // UPDATE
    public function update(Request $r, $id)
    {
        $article = Article::withTrashed()->findOrFail($id);

        $data = $r->validate([
            'title'        => ['required','string','max:200'],
            'body'         => ['required','string'],
            'status'       => ['required','in:draft,published'],
            'topic_label'  => ['nullable','string','max:100'],   // kita map ke topic_name di bawah
            'author_id'    => ['nullable','exists:users,id'],
            'thumbnail'    => ['nullable','image','max:4096'],
        ]);

        // upload thumbnail baru
        if ($r->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }
            $data['thumbnail'] = $r->file('thumbnail')->store('thumbnails','public');
        }

        // map topic_label -> topic_name (opsional)
        if (array_key_exists('topic_label', $data)) {
            $data['topic_name'] = $data['topic_label'] ?: null;
            unset($data['topic_label']);
        }

        // bila penulis diganti: sinkronkan user_id + publisher_slug
        if ($r->filled('author_id')) {
            $data['user_id'] = (int) $r->input('author_id');
            $author = User::findOrFail($data['user_id']);
            $author->ensurePublisherSlug(true);
            $data['publisher_slug'] = $author->publisher_slug;
        }

        $article->update($data);

        return redirect()->route('admin.artikel.show', $article->id)->with('ok','Artikel diperbarui.');
    }

    // SOFT DELETE
    public function destroy($id)
    {
        Article::findOrFail($id)->delete();
        return back()->with('ok','Artikel dipindah ke Sampah.');
    }

    // RESTORE
    public function restore($id)
    {
        Article::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('ok','Artikel dipulihkan.');
    }

    // HAPUS PERMANEN
    public function forceDelete($id)
    {
        Article::withTrashed()->findOrFail($id)->forceDelete();
        return back()->with('ok','Artikel dihapus permanen.');
    }
}
