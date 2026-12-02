<?php

namespace App\Http\Controllers;

use App\Models\EducationalVideo;
use App\Models\Gallery;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\SkmInfographic;
use App\Models\Slider;
use App\Models\Welcome;
use App\Support\OperatingHours;

class HomeController extends Controller
{
    public function index()
    {
        $sliders  = Slider::orderBy('position')->take(4)->get();
        $sambutan = Welcome::first() ?? new Welcome(['jabatan' => 'Kepala Puskesmas']);
        $clusters = OperatingHours::all();
        $latestNews = News::latest()->take(6)->get();

        // Galeri gabungan
        $newsPhotos = News::whereNotNull('image')->get()->map(fn ($n) => (object) [
            'title'      => $n->title,
            'image'      => $n->image,
            'source'     => 'Berita',
            'created_at' => $n->created_at,
        ]);

        $galleryPhotos = Gallery::all()->map(fn ($g) => (object) [
            'title'      => $g->title,
            'image'      => $g->image,
            'source'     => 'Galeri',
            'created_at' => $g->created_at,
        ]);

        $photos = $newsPhotos->concat($galleryPhotos)
            ->sortByDesc(fn ($p) => $p->created_at->timestamp)
            ->values()
            ->take(12);

        // Data dinamis baru
        $featuredVideo = EducationalVideo::where('is_featured', true)->first()
            ?? EducationalVideo::orderBy('sort_order')->first();
        $playlistVideos = EducationalVideo::when($featuredVideo, fn ($q) => $q->where('id', '!=', $featuredVideo->id))
            ->orderBy('sort_order')
            ->latest()
            ->take(3)
            ->get();

        $skmInfographics = SkmInfographic::orderBy('sort_order')->latest()->get();
        $settings = SiteSetting::allAsArray();

        return view('welcome', compact(
            'sliders',
            'sambutan',
            'clusters',
            'latestNews',
            'photos',
            'featuredVideo',
            'playlistVideos',
            'skmInfographics',
            'settings'
        ));
    }
}