<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class QuickButtonController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::allAsArray();
        return view('admin.quick-buttons.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $textKeys = [
            'qa1_badge', 'qa1_title', 'qa1_desc', 'qa1_url',
            'qa2_badge', 'qa2_title', 'qa2_desc', 'qa2_url',
            'qa3_badge', 'qa3_title', 'qa3_desc', 'qa3_url',
        ];

        $payload = $request->only($textKeys);
        SiteSetting::setMany($payload);

        return back()->with('success', 'Pengaturan 3 tombol akses cepat di bawah carousel berhasil disimpan.');
    }
}