<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceQuality;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ServiceQualityController extends Controller
{
    public function edit()
    {
        $quality  = class_exists(ServiceQuality::class) ? (ServiceQuality::first() ?? new ServiceQuality()) : null;
        $settings = SiteSetting::allAsArray();

        return view('admin.service-quality.edit', compact('quality', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:500',
            'caption'     => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $settings = SiteSetting::allAsArray();
        $oldImage = $settings['mutu_pelayanan_image'] ?? null;

        $updates = [
            'mutu_pelayanan_desc'    => $request->input('description'),
            'mutu_pelayanan_caption' => $request->input('caption', 'Sertifikat Akreditasi Paripurna UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara'),
        ];

        if ($request->hasFile('image')) {
            if (!empty($oldImage) && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $updates['mutu_pelayanan_image'] = $request->file('image')->store('mutu-pelayanan', 'public');
        }

        SiteSetting::setMany($updates);

        if (class_exists(ServiceQuality::class) && Schema::hasTable('service_qualities')) {
            $quality = ServiceQuality::first() ?? new ServiceQuality();
            if (Schema::hasColumn('service_qualities', 'description')) {
                $quality->description = $updates['mutu_pelayanan_desc'];
            }
            if (isset($updates['mutu_pelayanan_image'])) {
                if (Schema::hasColumn('service_qualities', 'image')) {
                    $quality->image = $updates['mutu_pelayanan_image'];
                } elseif (Schema::hasColumn('service_qualities', 'gambar')) {
                    $quality->gambar = $updates['mutu_pelayanan_image'];
                }
            }
            $quality->save();
        }

        return back()->with('success', 'Data Mutu Pelayanan & Sertifikat Akreditasi berhasil diperbarui.');
    }
}