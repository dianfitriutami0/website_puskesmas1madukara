<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkmInfographic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkmInfographicController extends Controller
{
    public function index()
    {
        $infographics = SkmInfographic::orderBy('sort_order')->latest()->get();
        return view('admin.skm.index', compact('infographics'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => 'nullable|string|max:255',
            'image'      => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $path = $request->file('image')->store('skm', 'public');

        SkmInfographic::create([
            'title'      => $data['title'] ?? 'Infografis SKM',
            'image'      => $path,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Poster Infografis SKM berhasil diunggah.');
    }

    public function destroy(SkmInfographic $skm)
    {
        if ($skm->image && Storage::disk('public')->exists($skm->image)) {
            Storage::disk('public')->delete($skm->image);
        }
        $skm->delete();

        return back()->with('success', 'Poster Infografis SKM berhasil dihapus.');
    }
}