<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class OperatingHours
{
    public static function defaults(): array
    {
        return [
            [
                'id' => 'klaster-2',
                'nama' => 'Klaster 2',
                'icon' => 'fa-female-pregnant',
                'warna' => 'hijau',
                'layanan' => [
                    ['nama' => 'Pemeriksaan Ibu Hamil dan Nifas', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pemeriksaan USG', 'jadwal' => 'Kamis - Jumat'],
                    ['nama' => 'Pemeriksaan Kesehatan Anak dan Remaja', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Imunisasi Bayi dan Balita', 'jadwal' => 'Setiap Rabu'],
                    ['nama' => 'Pelayanan Persalinan', 'jadwal' => 'Setiap Hari 24 Jam'],
                ],
            ],
            [
                'id' => 'klaster-3',
                'nama' => 'Klaster 3',
                'icon' => 'fa-person',
                'warna' => 'biru',
                'layanan' => [
                    ['nama' => 'Pemeriksaan Kesehatan Usia Dewasa', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pemeriksaan Kesehatan Lansia', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pemeriksaan Kespro & Calon Pengantin', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pelayanan KB', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pemeriksaan & Pengobatan HIV & IMS', 'jadwal' => 'Senin - Sabtu'],
                ],
            ],
            [
                'id' => 'klaster-4',
                'nama' => 'Klaster 4',
                'icon' => 'fa-lungs',
                'warna' => 'orange',
                'layanan' => [
                    ['nama' => 'Konseling Gizi & Sanitasi', 'jadwal' => 'Senin, Selasa & Kamis'],
                    ['nama' => 'Konseling Berhenti Merokok', 'jadwal' => 'Setiap Sabtu'],
                    ['nama' => 'Konseling HIV & IMS', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pemeriksaan & Pengobatan TBC', 'jadwal' => 'Setiap Kamis'],
                ],
            ],
            [
                'id' => 'lintas-klaster',
                'nama' => 'Lintas Klaster',
                'icon' => 'fa-hospital',
                'warna' => 'teal',
                'layanan' => [
                    ['nama' => 'Pelayanan Laboratorium', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pelayanan Farmasi', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pelayanan Kesehatan Gigi & Mulut', 'jadwal' => 'Senin - Sabtu'],
                    ['nama' => 'Pelayanan UGD', 'jadwal' => 'Setiap Hari 24 Jam'],
                    ['nama' => 'Pelayanan Rawat Inap', 'jadwal' => 'Setiap Hari 24 Jam'],
                ],
            ],
        ];
    }

    public static function all(): array
    {
        $path = config('puskesmas.operating_hours_path');

        if (!File::exists($path)) {
            return self::defaults();
        }

        $data = json_decode(File::get($path), true);
        $clusters = $data['clusters'] ?? null;

        if (!is_array($clusters) || count($clusters) !== 4) {
            return self::defaults();
        }

        return $clusters;
    }

    public static function save(array $clusters): void
    {
        $path = config('puskesmas.operating_hours_path');
        File::ensureDirectoryExists(dirname($path));

        $clean = collect($clusters)->take(4)->map(function ($cluster) {
            $layanan = collect($cluster['layanan'] ?? [])->map(fn ($l) => [
                'nama' => trim($l['nama'] ?? ''),
                'jadwal' => trim($l['jadwal'] ?? ''),
            ])->values()->all();

            return [
                'id' => trim($cluster['id'] ?? ''),
                'nama' => trim($cluster['nama'] ?? ''),
                'icon' => trim($cluster['icon'] ?? 'fa-circle'),
                'warna' => trim($cluster['warna'] ?? 'hijau'),
                'layanan' => $layanan,
            ];
        })->values()->all();

        File::put(
            $path,
            json_encode(['clusters' => $clean], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            true
        );
    }
}
