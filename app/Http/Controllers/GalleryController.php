<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\News;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class GalleryController extends Controller
{
    public function index(?Request $request = null)
    {
        $request = $request ?? request();
        $keyword = trim((string) $request->query('q', ''));
        $items   = collect();

        // 1. Ambil seluruh foto dari tabel Galeri
        if (Schema::hasTable('galleries')) {
            $galleryQuery = Gallery::query();

            if ($keyword !== '') {
                $galleryQuery->where(function ($q) use ($keyword) {
                    if (Schema::hasColumn('galleries', 'title')) {
                        $q->orWhere('title', 'like', "%{$keyword}%");
                    }
                    if (Schema::hasColumn('galleries', 'caption')) {
                        $q->orWhere('caption', 'like', "%{$keyword}%");
                    }
                    if (Schema::hasColumn('galleries', 'description')) {
                        $q->orWhere('description', 'like', "%{$keyword}%");
                    }
                });
            }

            foreach ($galleryQuery->get() as $photo) {
                $rawPath = $photo->image ?? $photo->photo ?? $photo->file_path ?? '';
                if ($rawPath === '') {
                    continue;
                }

                $date = Carbon::parse($photo->created_at ?? now());

                $items->push((object) [
                    'source'    => 'galeri',
                    'image'     => $rawPath,
                    'title'     => $photo->title ?? 'Dokumentasi Kegiatan',
                    'caption'   => $photo->caption ?? $photo->description ?? '',
                    'date'      => $date,
                    'timestamp' => $date->timestamp,
                    'news_url'  => null,
                ]);
            }
        }

        // 2. Ambil seluruh foto dari Berita yang dipublikasikan
        if (Schema::hasTable('news')) {
            $hasIsPublished = Schema::hasColumn('news', 'is_published');
            $hasPublishedAt = Schema::hasColumn('news', 'published_at');
            $hasExcerpt     = Schema::hasColumn('news', 'excerpt');

            $newsQuery = News::query()
                ->whereNotNull('image')
                ->where('image', '!=', '')
                ->when($hasIsPublished, fn ($q) => $q->where('is_published', true));

            if ($keyword !== '') {
                $newsQuery->where(function ($q) use ($keyword, $hasExcerpt) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhere('content', 'like', "%{$keyword}%");
                    if ($hasExcerpt) {
                        $q->orWhere('excerpt', 'like', "%{$keyword}%");
                    }
                });
            }

            foreach ($newsQuery->get() as $article) {
                $date = Carbon::parse(
                    ($hasPublishedAt && $article->published_at)
                        ? $article->published_at
                        : ($article->created_at ?? now())
                );

                $items->push((object) [
                    'source'    => 'berita',
                    'image'     => $article->image,
                    'title'     => $article->title,
                    'caption'   => $article->excerpt ?: strip_tags((string) $article->content),
                    'date'      => $date,
                    'timestamp' => $date->timestamp,
                    'news_url'  => route('news.show', $article->slug),
                ]);
            }
        }

        // 3. Urutkan gabungan foto dari yang paling baru & buat pagination (16 foto per halaman)
        $sorted  = $items->sortByDesc('timestamp')->values();
        $perPage = 16;
        $page    = LengthAwarePaginator::resolveCurrentPage();

        $galleries = new LengthAwarePaginator(
            $sorted->forPage($page, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        );

        $settings = SiteSetting::allAsArray();

        return view('galeri.index', compact('galleries', 'settings', 'keyword'));
    }
}