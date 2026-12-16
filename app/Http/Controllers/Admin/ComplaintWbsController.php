<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ComplaintWbsController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::allAsArray();
        return view('admin.complaint-wbs.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'wbs_form_url'      => 'required|url|max:255',
            'wbs_btn_sub'       => 'nullable|string|max:150',
            'wbs_btn_highlight' => 'nullable|string|max:150',
            'span_lapor_url'    => 'nullable|url|max:255',
        ]);

        $payload = $request->only([
            'wbs_form_url',
            'wbs_btn_sub',
            'wbs_btn_highlight',
            'span_lapor_url',
        ]);

        SiteSetting::setMany($payload);

        return back()->with('success', 'Pengaturan Whistleblowing System (WBS) berhasil disimpan.');
    }
}