<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ComplaintMechanism;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintMechanismController extends Controller
{
    public function edit()
    {
        $defaultPoints = implode("\n", [
            'Pengguna Layanan / Pasien / Masyarakat dapat memberikan Aduan, Masukan, Keluhan, Kritik, Saran melalui secara langsung maupun tidak langsung',
            'Secara Langsung yaitu Pengguna Layanan / Pasien / Masyarakat dapat memberikan Aduan, Masukan, Keluhan, Kritik, dan Saran kepada Pegawai Puskesmas Madukara 1',
            'Secara Tidak Langsung Pengguna Layanan / Pasien / Masyarakat dapat memberikan Aduan, Masukan, Keluhan, Kritik, dan Saran melalui media yang sudah di sediakan, seperti Kotak Saran, Instagram, Email, Facebook, dan Whatsapp.',
        ]);

        $mechanism = ComplaintMechanism::firstOrCreate([], [
            'title'     => 'Mekanisme Pengaduan',
            'subtitle'  => 'Tata cara dan prosedur penyampaian keluhan, kritik, saran, serta masukan masyarakat di UPTD Puskesmas Madukara 1.',
            'lead_text' => 'Berikut Merupakan Mekanisme Pengaduan Keluhan, Kritik, Saran dan Masukan di UPTD Puskesmas Madukara 1',
            'points'    => $defaultPoints,
        ]);

        return view('admin.complaint-mechanism.edit', compact('mechanism'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'title'     => ['required', 'string', 'max:255'],
            'subtitle'  => ['nullable', 'string', 'max:500'],
            'lead_text' => ['required', 'string', 'max:500'],
            'points'    => ['required', 'string'],
            'pdf_file'  => ['nullable', 'file', 'mimes:pdf', 'max:15360'],
        ]);

        $mechanism = ComplaintMechanism::firstOrCreate([]);

        if ($request->hasFile('pdf_file')) {
            if (!empty($mechanism->pdf_file) && Storage::disk('public')->exists($mechanism->pdf_file)) {
                Storage::disk('public')->delete($mechanism->pdf_file);
            }
            $validated['pdf_file'] = $request->file('pdf_file')->store('complaint-mechanism', 'public');
        }

        $mechanism->update($validated);

        return redirect()
            ->route('admin.complaint-mechanism.edit')
            ->with('success', 'Informasi dan dokumen PDF Mekanisme Pengaduan berhasil diperbarui.');
    }
}