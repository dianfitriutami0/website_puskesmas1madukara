<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\OperatingHours;
use Illuminate\Http\Request;

class OperatingHourController extends Controller
{
    public function edit()
    {
        $clusters = OperatingHours::all();
        return view('admin.jam-pelayanan.edit', ['clusters' => $clusters]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'clusters' => ['required', 'array', 'size:4'],
            'clusters.*.id' => ['required', 'string', 'max:30'],
            'clusters.*.nama' => ['required', 'string', 'max:60'],
            'clusters.*.icon' => ['nullable', 'string', 'max:50'],
            'clusters.*.warna' => ['nullable', 'string', 'max:20'],
            'clusters.*.layanan' => ['required', 'array'],
            'clusters.*.layanan.*.nama' => ['required', 'string', 'max:100'],
            'clusters.*.layanan.*.jadwal' => ['required', 'string', 'max:50'],
        ]);

        $clusters = [];

        foreach ($request->input('clusters') as $cluster) {
            $layanan = [];

            foreach (($cluster['layanan'] ?? []) as $l) {
                if (!empty(trim($l['nama'] ?? ''))) {
                    $layanan[] = [
                        'nama' => trim($l['nama']),
                        'jadwal' => trim($l['jadwal']) ?: '-',
                    ];
                }
            }

            $clusters[] = [
                'id' => $cluster['id'] ?? '',
                'nama' => trim($cluster['nama']),
                'icon' => $cluster['icon'] ?? 'fa-circle',
                'warna' => $cluster['warna'] ?? 'hijau',
                'layanan' => $layanan,
            ];
        }

        OperatingHours::save($clusters);

        return back()->with('success', 'Jadwal pelayanan berhasil disimpan.');
    }
}
