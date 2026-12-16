<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use App\Support\OperatingHours;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceTypeController extends Controller
{
    public function index()
    {
        $rawClusters = OperatingHours::all();
        $dbServices = ServiceType::all()->keyBy('slug');

        $subtitleMap = [
            'Klaster 2'      => 'Kesehatan Ibu, Anak & Remaja',
            'Klaster 3'      => 'Kesehatan Usia Dewasa & Lansia',
            'Klaster 4'      => 'Penanggulangan Penyakit Menular & Kesling',
            'Lintas Klaster' => 'Pelayanan Penunjang, Gawat Darurat & Rawat Inap',
        ];

        $colorMap = [
            'hijau'  => ['bg' => '#ecfdf5', 'border' => '#a7f3d0', 'accent' => '#047857', 'grad' => 'linear-gradient(135deg, #047857, #0f766e)'],
            'biru'   => ['bg' => '#f0f9ff', 'border' => '#bae6fd', 'accent' => '#0369a1', 'grad' => 'linear-gradient(135deg, #0369a1, #0284c7)'],
            'orange' => ['bg' => '#fffbeb', 'border' => '#fde68a', 'accent' => '#b45309', 'grad' => 'linear-gradient(135deg, #b45309, #d97706)'],
            'teal'   => ['bg' => '#ecfdf5', 'border' => '#99f6e4', 'accent' => '#0f766e', 'grad' => 'linear-gradient(135deg, #0f766e, #047857)'],
        ];

        $usedSlugs = [];
        $clusters = collect($rawClusters)->map(function ($cluster) use ($dbServices, $subtitleMap, $colorMap, &$usedSlugs) {
            $namaKlaster = $cluster['nama'] ?? '';
            $warna = strtolower($cluster['warna'] ?? 'hijau');
            $palette = $colorMap[$warna] ?? $colorMap['hijau'];

            $items = collect($cluster['layanan'] ?? [])->map(function ($srv, $index) use ($dbServices, $cluster, &$usedSlugs) {
                $nama = trim($srv['nama'] ?? '');
                $slug = Str::slug($nama);
                $usedSlugs[] = $slug;
                $dbModel = $dbServices->get($slug);

                return [
                    'index'     => $index,
                    'nama'      => $nama,
                    'slug'      => $slug,
                    'jadwal'    => $srv['jadwal'] ?? '-',
                    'icon'      => $dbModel?->icon ?? ($cluster['icon'] ?? 'fa-stethoscope'),
                    'deskripsi' => $dbModel?->deskripsi,
                    'status'    => $dbModel ? (bool) $dbModel->status : true,
                    'db_id'     => $dbModel?->id,
                ];
            })->values()->all();

            return [
                'id'       => $cluster['id'] ?? Str::slug($namaKlaster),
                'nama'     => $namaKlaster,
                'subtitle' => $subtitleMap[$namaKlaster] ?? 'Pelayanan Kesehatan Puskesmas Madukara 1',
                'icon'     => $cluster['icon'] ?? 'fa-stethoscope',
                'palette'  => $palette,
                'items'    => $items,
            ];
        })->values()->all();

        // Layanan tambahan di DB yang belum tercantum di klaster mana pun
        $unassigned = $dbServices->reject(fn ($item, $slug) => in_array($slug, $usedSlugs, true))->values();

        $totalLayanan = collect($clusters)->sum(fn ($c) => count($c['items'])) + $unassigned->count();

        return view('admin.service-types.index', compact('clusters', 'unassigned', 'totalLayanan'));
    }

    public function create(Request $request)
    {
        $clusters = OperatingHours::all();
        $selectedClusterId = $request->query('cluster', 'klaster-2');

        return view('admin.service-types.create', compact('clusters', 'selectedClusterId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cluster_id' => 'required|string',
            'nama'       => 'required|string|max:255',
            'jadwal'     => 'required|string|max:120',
            'slug'       => 'nullable|string|max:255',
            'deskripsi'  => 'nullable|string',
            'konten'     => 'nullable|string',
            'icon'       => 'nullable|string|max:100',
            'status'     => 'nullable|boolean',
        ]);

        $nama = trim($request->nama);
        $jadwal = trim($request->jadwal);
        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($nama);

        // 1. Tambahkan ke OperatingHours (JSON) sesuai klaster yang dipilih
        $clusters = OperatingHours::all();
        $clusterNama = '';
        foreach ($clusters as &$cluster) {
            if (($cluster['id'] ?? '') === $request->cluster_id) {
                $clusterNama = $cluster['nama'] ?? '';
                $cluster['layanan'][] = [
                    'nama'   => $nama,
                    'jadwal' => $jadwal,
                ];
                break;
            }
        }
        unset($cluster);
        OperatingHours::save($clusters);

        // 2. Simpan/perbarui detail ke database service_types
        ServiceType::updateOrCreate(
            ['slug' => $slug],
            [
                'nama'      => $nama,
                'deskripsi' => $request->deskripsi ?: ('Pelayanan ' . $nama . ($clusterNama ? ' (' . $clusterNama . ')' : '') . ' dengan jadwal ' . $jadwal . '.'),
                'konten'    => $request->konten,
                'icon'      => $request->icon ?: 'fa-stethoscope',
                'urutan'    => ServiceType::max('urutan') + 1,
                'status'    => $request->boolean('status', true),
            ]
        );

        return redirect()
            ->route('admin.service-types.index')
            ->with('success', 'Jenis layanan berhasil ditambahkan ke ' . ($clusterNama ?: 'klaster') . '.');
    }

    public function edit(Request $request, string $serviceType)
    {
        $clusters = OperatingHours::all();
        $foundClusterId = $request->query('cluster', 'klaster-2');
        $foundIndex = null;
        $jadwal = '';
        $nama = '';

        // Cari layanan di OperatingHours berdasarkan ID DB atau slug
        $model = is_numeric($serviceType)
            ? ServiceType::find($serviceType)
            : ServiceType::where('slug', $serviceType)->first();

        $targetSlug = $model?->slug ?? Str::slug($serviceType);

        foreach ($clusters as $c) {
            foreach (($c['layanan'] ?? []) as $idx => $srv) {
                if (Str::slug($srv['nama'] ?? '') === $targetSlug) {
                    $foundClusterId = $c['id'];
                    $foundIndex = $idx;
                    $nama = $srv['nama'];
                    $jadwal = $srv['jadwal'] ?? '';
                    break 2;
                }
            }
        }

        if (!$model && $nama === '') {
            abort(404);
        }

        if (!$model) {
            $model = ServiceType::create([
                'nama'      => $nama,
                'slug'      => $targetSlug,
                'deskripsi' => 'Pelayanan ' . $nama . ' dengan jadwal ' . ($jadwal ?: '-') . '.',
                'icon'      => 'fa-stethoscope',
                'status'    => true,
            ]);
        }

        return view('admin.service-types.edit', [
            'serviceType'    => $model,
            'clusters'       => $clusters,
            'currentCluster' => $foundClusterId,
            'itemIndex'      => $foundIndex,
            'jadwal'         => $jadwal,
        ]);
    }

    public function update(Request $request, ServiceType $serviceType)
    {
        $request->validate([
            'cluster_id' => 'required|string',
            'nama'       => 'required|string|max:255',
            'jadwal'     => 'required|string|max:120',
            'slug'       => 'nullable|string|max:255|unique:service_types,slug,' . $serviceType->id,
            'deskripsi'  => 'nullable|string',
            'konten'     => 'nullable|string',
            'icon'       => 'nullable|string|max:100',
            'status'     => 'nullable|boolean',
        ]);

        $oldSlug = $serviceType->slug;
        $newNama = trim($request->nama);
        $newJadwal = trim($request->jadwal);
        $newSlug = $request->slug ? Str::slug($request->slug) : Str::slug($newNama);

        // Sinkronkan perubahan ke OperatingHours (JSON)
        $clusters = OperatingHours::all();
        $updatedInSameCluster = false;

        foreach ($clusters as &$cluster) {
            $layananList = $cluster['layanan'] ?? [];
            foreach ($layananList as $idx => $srv) {
                if (Str::slug($srv['nama'] ?? '') === $oldSlug) {
                    if (($cluster['id'] ?? '') === $request->cluster_id) {
                        // Update di klaster yang sama
                        $cluster['layanan'][$idx] = [
                            'nama'   => $newNama,
                            'jadwal' => $newJadwal,
                        ];
                        $updatedInSameCluster = true;
                    } else {
                        // Hapus dari klaster lama jika dipindah klaster
                        array_splice($cluster['layanan'], $idx, 1);
                    }
                    break 2;
                }
            }
        }
        unset($cluster);

        // Jika pindah klaster atau belum ada di JSON, masukkan ke klaster tujuan
        if (!$updatedInSameCluster) {
            foreach ($clusters as &$cluster) {
                if (($cluster['id'] ?? '') === $request->cluster_id) {
                    $cluster['layanan'][] = [
                        'nama'   => $newNama,
                        'jadwal' => $newJadwal,
                    ];
                    break;
                }
            }
            unset($cluster);
        }

        OperatingHours::save($clusters);

        $serviceType->update([
            'nama'      => $newNama,
            'slug'      => $newSlug,
            'deskripsi' => $request->deskripsi,
            'konten'    => $request->konten,
            'icon'      => $request->icon ?: $serviceType->icon,
            'status'    => $request->has('status') ? $request->boolean('status') : $serviceType->status,
        ]);

        return redirect()
            ->route('admin.service-types.index')
            ->with('success', 'Jenis layanan berhasil diperbarui.');
    }

    public function destroy(ServiceType $serviceType)
    {
        $targetSlug = $serviceType->slug;

        // Hapus juga dari OperatingHours (JSON)
        $clusters = OperatingHours::all();
        foreach ($clusters as &$cluster) {
            $cluster['layanan'] = collect($cluster['layanan'] ?? [])
                ->reject(fn ($srv) => Str::slug($srv['nama'] ?? '') === $targetSlug)
                ->values()
                ->all();
        }
        unset($cluster);
        OperatingHours::save($clusters);

        $serviceType->delete();

        return redirect()
            ->route('admin.service-types.index')
            ->with('success', 'Jenis layanan berhasil dihapus dari klaster.');
    }

    public function toggleStatus(ServiceType $serviceType)
    {
        $serviceType->update(['status' => !$serviceType->status]);

        return redirect()
            ->route('admin.service-types.index')
            ->with('success', 'Status jenis layanan berhasil diubah.');
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $id) {
            ServiceType::where('id', $id)->update(['urutan' => $index]);
        }
        return response()->json(['success' => true]);
    }
}