<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Method bawaan (tetap dipertahankan agar aman)
    public function edit()
    {
        $profile  = Profile::first() ?? new Profile();
        $settings = SiteSetting::allAsArray();
        return view('admin.profiles.edit', compact('profile', 'settings'));
    }

    // --- 1. SUB-MENU: PROFIL ---
    public function editProfil()
    {
        $profile  = Profile::first() ?? new Profile();
        $settings = SiteSetting::allAsArray();
        return view('admin.profiles.tentang', compact('profile', 'settings'));
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'profil_title'         => 'required|string|max:255',
            'profil_subtitle'      => 'nullable|string|max:500',
            'profil_p1'            => 'required|string',
            'profil_p2'            => 'required|string',
            'profil_p3'            => 'required|string',
            'stat_status'          => 'nullable|string|max:100',
            'stat_jarak'           => 'nullable|string|max:100',
            'stat_luas'            => 'nullable|string|max:100',
            'stat_desa_count'      => 'nullable|string|max:100',
            'sk_rawat_inap'        => 'nullable|string|max:150',
            'sk_rawat_inap_desc'   => 'nullable|string|max:255',
            'sk_poned'             => 'nullable|string|max:150',
            'sk_poned_desc'        => 'nullable|string|max:255',
            'izin_operasional'     => 'nullable|string|max:150',
            'izin_ops_desc'        => 'nullable|string|max:255',
            'koordinat'            => 'nullable|string|max:200',
            'koordinat_desc'       => 'nullable|string|max:255',
            'batas_utara'          => 'nullable|string|max:500',
            'batas_timur'          => 'nullable|string|max:500',
            'batas_barat'          => 'nullable|string|max:500',
            'batas_selatan'        => 'nullable|string|max:500',
            'luas_km'              => 'nullable|string|max:100',
            'luas_ha'              => 'nullable|string|max:100',
            'daftar_desa'          => 'required|string',
            'peta_wilayah_caption' => 'nullable|string|max:255',
            'peta_wilayah_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $current = SiteSetting::allAsArray();
        $payload = collect($data)->except(['peta_wilayah_image'])->toArray();

        if ($request->hasFile('peta_wilayah_image')) {
            if (!empty($current['peta_wilayah_image']) && Storage::disk('public')->exists($current['peta_wilayah_image'])) {
                Storage::disk('public')->delete($current['peta_wilayah_image']);
            }
            $payload['peta_wilayah_image'] = $request->file('peta_wilayah_image')->store('profil', 'public');
        }

        SiteSetting::setMany($payload);
        return back()->with('success', 'Data Gambaran Umum Profil Puskesmas berhasil diperbarui.');
    }

    // --- 2. SUB-MENU: VISI, MISI & MOTTO ---
    public function editVisiMisi()
    {
        $profile  = Profile::first() ?? new Profile();
        $settings = SiteSetting::allAsArray();
        return view('admin.profiles.visi-misi', compact('profile', 'settings'));
    }

    public function updateVisiMisi(Request $request)
    {
        $data = $request->validate([
            'visi_misi_title'    => 'nullable|string|max:255',
            'visi_misi_subtitle' => 'nullable|string|max:500',
            'visi_misi_caption'  => 'nullable|string|max:255',
            'visi_misi_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'vision'             => 'required|string',
            'mission'            => 'required|string',
            'motto'              => 'required|string',
        ]);

        $current = SiteSetting::allAsArray();
        $payload = collect($data)->except(['visi_misi_image'])->toArray();

        if ($request->hasFile('visi_misi_image')) {
            if (!empty($current['visi_misi_image']) && Storage::disk('public')->exists($current['visi_misi_image'])) {
                Storage::disk('public')->delete($current['visi_misi_image']);
            }
            $payload['visi_misi_image'] = $request->file('visi_misi_image')->store('profil', 'public');
        }

        SiteSetting::setMany($payload);
        return back()->with('success', 'Data Visi, Misi & Motto berhasil diperbarui.');
    }

    // --- 3. SUB-MENU: TATA NILAI ---
    public function editTataNilai()
    {
        $profile  = Profile::first() ?? new Profile();
        $settings = SiteSetting::allAsArray();
        return view('admin.profiles.tata-nilai', compact('profile', 'settings'));
    }

    public function updateTataNilai(Request $request)
    {
        $data = $request->validate([
            'values' => 'required|string',
        ]);

        SiteSetting::setMany($data);
        return back()->with('success', 'Data Tata Nilai berhasil diperbarui.');
    }

    // --- 4. SUB-MENU: STRUKTUR ORGANISASI ---
    public function editStruktur()
    {
        $settings = SiteSetting::allAsArray();
        return view('admin.profiles.struktur', compact('settings'));
    }

    public function updateStruktur(Request $request)
    {
        $data = $request->validate([
            'struktur_title'            => 'nullable|string|max:255',
            'struktur_intro'            => 'nullable|string|max:500',
            'struktur_caption'          => 'nullable|string|max:255',
            'struktur_kepala_jabatan'   => 'nullable|string|max:150',
            'struktur_kepala_nama'      => 'nullable|string|max:150',
            'struktur_organisasi_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $current = SiteSetting::allAsArray();
        $payload = collect($data)->except(['struktur_organisasi_image'])->toArray();

        if ($request->hasFile('struktur_organisasi_image')) {
            if (!empty($current['struktur_organisasi_image']) && Storage::disk('public')->exists($current['struktur_organisasi_image'])) {
                Storage::disk('public')->delete($current['struktur_organisasi_image']);
            }
            $payload['struktur_organisasi_image'] = $request->file('struktur_organisasi_image')->store('profil', 'public');
        }

        SiteSetting::setMany($payload);
        return back()->with('success', 'Data Struktur Organisasi berhasil diperbarui.');
    }
}