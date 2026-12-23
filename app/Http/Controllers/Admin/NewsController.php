<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NewsController extends Controller
{
    private const IMAGE_DIR = 'news';

    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $term = trim($search);

        $news = News::query()
            ->when($term !== '', function ($query) use ($term) {
                $like = "%{$term}%";
                $query->where(function ($q) use ($like) {
                    $q->whereLike('title', $like)
                        ->orWhereLike('category', $like)
                        ->orWhereLike('body', $like);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news', 'search'));
    }

    public function create(): View
    {
        return view('admin.news.create');
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store(self::IMAGE_DIR, 'public');
        } else {
            unset($data['image']);
        }

        News::create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(News $news): RedirectResponse
    {
        return redirect()->route('admin.news.edit', $news);
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();

        if ($data['title'] !== $news->title) {
            $data['slug'] = $this->generateUniqueSlug($data['title'], $news->id);
        }

        if ($request->hasFile('image')) {
            $this->deleteStoredFile($news->image);
            $data['image'] = $request->file('image')->store(self::IMAGE_DIR, 'public');
        } else {
            unset($data['image']);
        }

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteStoredFile($news->image);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $counter = 1;

        while (
            News::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && Str::startsWith($path, self::IMAGE_DIR . '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
