<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ServiceStandards;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceStandardController extends Controller
{
    public function edit()
    {
        $cover     = ServiceStandards::cover();
        $standards = ServiceStandards::all();

        return view('admin.service-standards.edit', compact('cover', 'standards'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'cover.title'         => ['required', 'string', 'max:150'],
            'cover.description'   => ['nullable', 'string', 'max:500'],
            'cover.image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'items'               => ['required', 'array'],
            'items.*.slug'        => ['required', 'string'],
            'items.*.nama'        => ['required', 'string', 'max:120'],
            'items.*.description' => ['nullable', 'string', 'max:500'],
            'items.*.image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        // 1. Simpan Poster Sampul Utama (Standar Pelayanan Publik)
        $existingCover = ServiceStandards::cover();
        $coverImage    = $existingCover['image'] ?? null;

        if ($request->hasFile('cover.image')) {
            if (!empty($coverImage) && Storage::disk('public')->exists($coverImage)) {
                Storage::disk('public')->delete($coverImage);
            }
            $coverImage = $request->file('cover.image')->store('standar-layanan', 'public');
        }

        ServiceStandards::saveCover([
            'title'       => $request->input('cover.title'),
            'description' => $request->input('cover.description'),
            'image'       => $coverImage,
        ]);

        // 2. Simpan 9 Poster Standar Layanan Unit
        $existingBySlug = [];
        foreach (ServiceStandards::all() as $row) {
            $existingBySlug[$row['slug']] = $row;
        }

        $updated = [];
        foreach ($request->input('items', []) as $idx => $row) {
            $slug     = $row['slug'];
            $oldImage = $existingBySlug[$slug]['image'] ?? null;
            $newImage = $oldImage;

            if ($request->hasFile("items.$idx.image")) {
                if (!empty($oldImage) && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
                $newImage = $request->file("items.$idx.image")->store('standar-layanan', 'public');
            }

            $updated[] = [
                'slug'        => $slug,
                'nama'        => trim($row['nama']),
                'description' => trim($row['description'] ?? ''),
                'image'       => $newImage,
            ];
        }

        ServiceStandards::save($updated);

        return back()->with('success', 'Poster Sampul & seluruh Standar Layanan berhasil disimpan.');
    }
}