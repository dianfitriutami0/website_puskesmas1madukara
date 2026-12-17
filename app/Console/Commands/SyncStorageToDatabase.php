<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SyncStorageToDatabase extends Command
{
    protected $signature = 'storage:sync-db';
    protected $description = 'Mendaftarkan ulang file di storage/app/public ke database';

    public function handle()
    {
        $disk = Storage::disk('public');

        // 1. Sliders
        $pos = 1;
        foreach ($disk->files('sliders') as $file) {
            if ($pos <= 4) {
                DB::table('sliders')->updateOrInsert(
                    ['position' => $pos],
                    ['title' => 'Slider ' . $pos, 'image' => $file, 'created_at' => now(), 'updated_at' => now()]
                );
                $pos++;
            }
        }

        // 2. News (Berita)
        foreach ($disk->files('news') as $i => $file) {
            DB::table('news')->updateOrInsert(
                ['image' => $file],
                [
                    'title' => 'Berita Puskesmas #' . ($i + 1),
                    'slug' => 'berita-puskesmas-' . ($i + 1) . '-' . Str::random(4),
                    'content' => '<p>Silakan lengkapi isi berita melalui panel admin.</p>',
                    'is_published' => 1,
                    'published_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 3. Gallery (Galeri)
        foreach ($disk->files('gallery') as $i => $file) {
            DB::table('galleries')->updateOrInsert(
                ['image' => $file],
                ['title' => 'Dokumentasi Kegiatan #' . ($i + 1), 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // 4. Sambutan
        $sambutanFiles = $disk->files('sambutan');
        if (!empty($sambutanFiles)) {
            DB::table('welcomes')->updateOrInsert(
                ['id' => 1],
                [
                    'nama_lengkap' => 'Kepala Puskesmas Madukara 1',
                    'jabatan' => 'Kepala Puskesmas',
                    'foto' => $sambutanFiles[0],
                    'sambutan' => 'Selamat datang di website resmi UPTD Puskesmas Madukara 1.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 5. Complaint Mechanism (PDF)
        $pdfFiles = $disk->files('complaint-mechanism');
        if (!empty($pdfFiles)) {
            DB::table('complaint_mechanisms')->updateOrInsert(
                ['id' => 1],
                ['title' => 'Mekanisme Pengaduan', 'pdf_file' => $pdfFiles[0], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        $this->info('Seluruh file di storage/app/public berhasil didaftarkan kembali ke database!');
    }
}