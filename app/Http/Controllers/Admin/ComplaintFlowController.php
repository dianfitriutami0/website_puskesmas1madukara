<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplaintFlow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintFlowController extends Controller
{
    public function edit()
    {
        $flow = ComplaintFlow::firstOrCreate([], [
            'title'    => 'Alur Pengaduan Masyarakat',
            'subtitle' => 'Tata cara dan tahapan penyampaian pengaduan layanan kesehatan Puskesmas Madukara 1.',
        ]);

        return view('admin.complaint-flow.edit', compact('flow'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'subtitle'    => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $flow = ComplaintFlow::firstOrCreate([]);

        if ($request->hasFile('image')) {
            if (!empty($flow->image) && Storage::disk('public')->exists($flow->image)) {
                Storage::disk('public')->delete($flow->image);
            }
            $validated['image'] = $request->file('image')->store('complaint-flow', 'public');
        }

        $flow->update($validated);

        return redirect()
            ->route('admin.complaint-flow.edit')
            ->with('success', 'Gambar & informasi Alur Pengaduan berhasil diperbarui.');
    }
}