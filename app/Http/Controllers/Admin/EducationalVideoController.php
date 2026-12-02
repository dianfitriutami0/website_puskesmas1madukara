<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EducationalVideo;
use Illuminate\Http\Request;

class EducationalVideoController extends Controller
{
    public function index()
    {
        $videos = EducationalVideo::orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('admin.videos.index', compact('videos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'youtube_url' => 'required|url|max:500',
            'is_featured' => 'nullable|boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $isFeatured = $request->boolean('is_featured');
        if ($isFeatured) {
            EducationalVideo::where('is_featured', true)->update(['is_featured' => false]);
        }

        EducationalVideo::create([
            'title'       => $data['title'],
            'youtube_url' => $data['youtube_url'],
            'is_featured' => $isFeatured,
            'sort_order'  => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Video edukasi berhasil ditambahkan.');
    }

    public function update(Request $request, EducationalVideo $video)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'youtube_url' => 'required|url|max:500',
            'is_featured' => 'nullable|boolean',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $isFeatured = $request->boolean('is_featured');
        if ($isFeatured) {
            EducationalVideo::where('id', '!=', $video->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $video->update([
            'title'       => $data['title'],
            'youtube_url' => $data['youtube_url'],
            'is_featured' => $isFeatured,
            'sort_order'  => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Video edukasi berhasil diperbarui.');
    }

    public function destroy(EducationalVideo $video)
    {
        $video->delete();
        return back()->with('success', 'Video edukasi berhasil dihapus.');
    }
}