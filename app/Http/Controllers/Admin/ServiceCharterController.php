<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCharter;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ServiceCharterController extends Controller
{
    public function edit()
    {
        $charter  = class_exists(ServiceCharter::class) ? (ServiceCharter::first() ?? new ServiceCharter()) : null;
        $settings = SiteSetting::allAsArray();

        return view('admin.service-charter.edit', compact('charter', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'caption' => 'nullable|string|max:255',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $settings = SiteSetting::allAsArray();
        $oldImage = $settings['maklumat_pelayanan_image'] ?? null;

        $updates = [
            'maklumat_pelayanan_caption' => $request->input('caption', 'Maklumat Pelayanan UPTD Puskesmas Madukara 1 Kabupaten Banjarnegara'),
        ];

        if ($request->hasFile('image')) {
            if (!empty($oldImage) && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            $updates['maklumat_pelayanan_image'] = $request->file('image')->store('maklumat', 'public');
        }

        SiteSetting::setMany($updates);

        // Sinkronisasi juga ke tabel service_charters jika kolomnya tersedia
        if (class_exists(ServiceCharter::class) && Schema::hasTable('service_charters')) {
            $charter = ServiceCharter::first() ?? new ServiceCharter();
            if (Schema::hasColumn('service_charters', 'title')) {
                $charter->title = 'Maklumat Pelayanan';
            }
            if (isset($updates['maklumat_pelayanan_image'])) {
                if (Schema::hasColumn('service_charters', 'image')) {
                    $charter->image = $updates['maklumat_pelayanan_image'];
                } elseif (Schema::hasColumn('service_charters', 'gambar')) {
                    $charter->gambar = $updates['maklumat_pelayanan_image'];
                }
            }
            $charter->save();
        }

        return back()->with('success', 'Gambar Maklumat Pelayanan berhasil diperbarui.');
    }
}