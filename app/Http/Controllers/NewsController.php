<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NewsController extends Controller
{
    public function index(?Request $request = null)
    {
        $request        = $request ?? request();
        $keyword        = trim((string) $request->query('q', ''));
        $hasExcerpt     = Schema::hasColumn('news', 'excerpt');
        $hasIsPublished = Schema::hasColumn('news', 'is_published');
        $hasPublishedAt = Schema::hasColumn('news', 'published_at');

        $news = News::query()
            ->when($hasIsPublished, fn ($q) => $q->where('is_published', true))
            ->when($keyword !== '', function ($query) use ($keyword, $hasExcerpt) {
                $query->where(function ($q) use ($keyword, $hasExcerpt) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhere('content', 'like', "%{$keyword}%");
                    if ($hasExcerpt) {
                        $q->orWhere('excerpt', 'like', "%{$keyword}%");
                    }
                });
            })
            ->when($hasPublishedAt, fn ($q) => $q->orderByDesc('published_at'))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $settings = SiteSetting::allAsArray();

        return view('berita.index', compact('news', 'settings', 'keyword'));
    }

    public function show(string $slug)
    {
        $hasIsPublished = Schema::hasColumn('news', 'is_published');
        $hasPublishedAt = Schema::hasColumn('news', 'published_at');

        $news = News::where('slug', $slug)
            ->when($hasIsPublished, fn ($q) => $q->where('is_published', true))
            ->firstOrFail();

        $related = News::query()
            ->when($hasIsPublished, fn ($q) => $q->where('is_published', true))
            ->where('id', '!=', $news->id)
            ->when($hasPublishedAt, fn ($q) => $q->orderByDesc('published_at'))
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        $settings = SiteSetting::allAsArray();

        return view('berita.show', compact('news', 'related', 'settings'));
    }
}