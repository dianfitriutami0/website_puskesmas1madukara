<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use App\Support\OperatingHours;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceTypeSeeder extends Seeder
{
    public function run(): void
    {
        $urutan = 1;
        foreach (OperatingHours::all() as $cluster) {
            $namaKlaster = $cluster['nama'] ?? '';
            foreach ($cluster['layanan'] ?? [] as $layanan) {
                $nama = trim($layanan['nama'] ?? '');
                if ($nama === '') {
                    continue;
                }

                ServiceType::updateOrCreate(
                    ['slug' => Str::slug($nama)],
                    [
                        'nama'      => $nama,
                        'deskripsi' => 'Pelayanan ' . $nama . ' (' . $namaKlaster . ') dengan jadwal operasional ' . ($layanan['jadwal'] ?? '-') . '.',
                        'konten'    => '<p>Informasi detail mengenai pelayanan <strong>' . e($nama) . '</strong> pada ' . e($namaKlaster) . ' UPTD Puskesmas Madukara 1.</p><p>Silakan edit deskripsi, persyaratan, alur pelayanan, atau informasi tambahan lainnya melalui panel admin.</p>',
                        'icon'      => $cluster['icon'] ?? 'fa-stethoscope',
                        'urutan'    => $urutan++,
                        'status'    => true,
                    ]
                );
            }
        }
    }
}