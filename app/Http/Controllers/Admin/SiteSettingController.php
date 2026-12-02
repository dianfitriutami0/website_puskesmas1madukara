<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::allAsArray();
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $textKeys = [
            // Identitas & Kontak
            'puskesmas_name', 'address', 'phone', 'email', 'whatsapp', 'whatsapp_display',
            'instagram_url', 'instagram_handle', 'youtube_url', 'tiktok_url', 'tiktok_handle', 'facebook_url',
            'maps_embed_url',
            // Quick Access 1
            'qa1_badge', 'qa1_title', 'qa1_desc', 'qa1_url',
            // Quick Access 2
            'qa2_badge', 'qa2_title', 'qa2_desc', 'qa2_url',
            // Quick Access 3
            'qa3_badge', 'qa3_title', 'qa3_desc', 'qa3_url',
            // Pengaduan & Survei
            'span_lapor_url',
            'skm_btn_title', 'skm_btn_sub', 'skm_form_url',
            'aduan_btn_title', 'aduan_btn_sub', 'aduan_form_url',
            'wbs_btn_sub', 'wbs_btn_highlight', 'wbs_form_url',
        ];

        $payload = $request->only($textKeys);

        // Handle upload gambar/logo opsional
        $imageKeys = ['logo_puskesmas', 'logo_kemenkes', 'logo_kabupaten', 'logo_span_lapor'];
        $current = SiteSetting::allAsArray();

        foreach ($imageKeys as $imgKey) {
            if ($request->hasFile($imgKey)) {
                $request->validate([$imgKey => 'image|mimes:png,jpg,jpeg,webp,svg|max:2048']);
                if (!empty($current[$imgKey]) && Storage::disk('public')->exists($current[$imgKey])) {
                    Storage::disk('public')->delete($current[$imgKey]);
                }
                $payload[$imgKey] = $request->file($imgKey)->store('branding', 'public');
            }
        }

        SiteSetting::setMany($payload);

        return back()->with('success', 'Pengaturan beranda, tautan layanan, dan kontak berhasil disimpan.');
    }
}