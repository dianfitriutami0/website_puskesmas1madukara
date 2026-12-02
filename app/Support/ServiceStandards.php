<?php

namespace App\Support;

use App\Models\SiteSetting;

class ServiceStandards
{
    public static function cover(): array
    {
        $settings = SiteSetting::allAsArray();

        return [
            'title'       => $settings['service_standards_cover_title'] ?? 'Standar Pelayanan Publik di UPTD Puskesmas Madukara 1',
            'description' => $settings['service_standards_cover_desc'] ?? 'Gambaran umum 9 jenis standar pelayanan publik yang diselenggarakan di UPTD Puskesmas Madukara 1 dengan motto "Satu Tekad Berikan Pelayanan Terbaik".',
            'image'       => $settings['service_standards_cover_image'] ?? null,
        ];
    }

    public static function saveCover(array $data): void
    {
        SiteSetting::setMany([
            'service_standards_cover_title' => trim($data['title'] ?? 'Standar Pelayanan Publik di UPTD Puskesmas Madukara 1'),
            'service_standards_cover_desc'  => trim($data['description'] ?? ''),
            'service_standards_cover_image' => $data['image'] ?? null,
        ]);
    }

    public static function defaults(): array
    {
        return [
            [
                'slug'        => 'pendaftaran',
                'nama'        => 'Pelayanan Pendaftaran',
                'icon'        => 'fa-id-card-clip',
                'description' => 'Standar pelayanan loket pendaftaran pasien rawat jalan dan pendaftaran online di UPTD Puskesmas Madukara 1.',
                'image'       => null,
            ],
            [
                'slug'        => 'pemeriksaan-umum',
                'nama'        => 'Pelayanan Pemeriksaan Umum',
                'icon'        => 'fa-stethoscope',
                'description' => 'Standar pelayanan pemeriksaan kesehatan umum dan konsultasi medis di UPTD Puskesmas Madukara 1.',
                'image'       => null,
            ],
            [
                'slug'        => 'tindakan-umum',
                'nama'        => 'Pelayanan Tindakan Umum',
                'icon'        => 'fa-kit-medical',
                'description' => 'Standar pelayanan tindakan medis dasar, perawatan luka, dan kegawatdaruratan di UPTD Puskesmas Madukara 1.',
                'image'       => null,
            ],
            [
                'slug'        => 'kia',
                'nama'        => 'Pelayanan Kesehatan Ibu dan Anak',
                'icon'        => 'fa-person-breastfeeding',
                'description' => 'Standar pelayanan pemeriksaan kehamilan (ANC), kesehatan ibu nifas, bayi, balita, dan KB.',
                'image'       => null,
            ],
            [
                'slug'        => 'imunisasi',
                'nama'        => 'Pelayanan Imunisasi',
                'icon'        => 'fa-syringe',
                'description' => 'Standar pelayanan imunisasi dasar lengkap dan imunisasi lanjutan bagi bayi, balita, dan anak sekolah.',
                'image'       => null,
            ],
            [
                'slug'        => 'gigi',
                'nama'        => 'Pelayanan Gigi dan Mulut',
                'icon'        => 'fa-tooth',
                'description' => 'Standar pelayanan pemeriksaan, pengobatan, pencabutan, dan perawatan kesehatan gigi serta mulut.',
                'image'       => null,
            ],
            [
                'slug'        => 'laboratorium',
                'nama'        => 'Pelayanan Laboratorium',
                'icon'        => 'fa-flask-vial',
                'description' => 'Standar pelayanan pemeriksaan penunjang laboratorium klinik dasar di UPTD Puskesmas Madukara 1.',
                'image'       => null,
            ],
            [
                'slug'        => 'kasir',
                'nama'        => 'Pelayanan Kasir',
                'icon'        => 'fa-cash-register',
                'description' => 'Standar pelayanan administrasi pembayaran retribusi pelayanan kesehatan sesuai peraturan daerah yang berlaku.',
                'image'       => null,
            ],
            [
                'slug'        => 'farmasi',
                'nama'        => 'Pelayanan Obat dan Kefarmasian',
                'icon'        => 'fa-pills',
                'description' => 'Standar pelayanan resep obat, peracikan, penyerahan obat, serta pemberian informasi obat (PIO).',
                'image'       => null,
            ],
        ];
    }

    public static function all(): array
    {
        $settings = SiteSetting::allAsArray();
        $saved    = !empty($settings['service_standards_data'])
            ? json_decode($settings['service_standards_data'], true)
            : [];

        $savedBySlug = [];
        if (is_array($saved)) {
            foreach ($saved as $row) {
                if (!empty($row['slug'])) {
                    $savedBySlug[$row['slug']] = $row;
                }
            }
        }

        $result = [];
        foreach (self::defaults() as $item) {
            $slug = $item['slug'];
            if (isset($savedBySlug[$slug])) {
                $item['nama']        = $savedBySlug[$slug]['nama'] ?? $item['nama'];
                $item['description'] = $savedBySlug[$slug]['description'] ?? $item['description'];
                $item['image']       = $savedBySlug[$slug]['image'] ?? null;
            }
            $result[] = $item;
        }

        return $result;
    }

    public static function save(array $items): void
    {
        SiteSetting::setMany([
            'service_standards_data' => json_encode(array_values($items), JSON_UNESCAPED_UNICODE),
        ]);
    }
}