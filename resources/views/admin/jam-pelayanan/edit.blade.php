@extends('layouts.admin')

@section('title', 'Jadwal Pelayanan')
@section('heading', 'Jadwal Pelayanan')
@section('breadcrumb', 'Jadwal Pelayanan')

@section('content')
<div class="card" style="margin-bottom: 24px; width: 100%; box-sizing: border-box;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: var(--mint); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-hospital" style="font-size: 20px; color: var(--primary-color);"></i>
        </div>
        <div>
            <p style="font-size: 14px; color: var(--muted); margin-bottom: 2px;">Pengaturan Jadwal Pelayanan</p>
            <p style="font-size: 13px; color: var(--ink);">Kelola jadwal pelayanan berdasarkan Klaster ILP. Isikan nama layanan dan jadwal untuk setiap klaster.</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div style="background: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fa-solid fa-check-circle" style="font-size: 18px;"></i>
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ url('admin/jam-pelayanan') }}" style="width: 100%; box-sizing: border-box;">
    @method('PUT')
    @csrf

    {{-- Cluster Navigation Tabs --}}
    <div style="display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap;">
        @php
            $clusterColors = [
                'klaster-2' => ['bg' => '#d1fae5', 'text' => '#065f46', 'border' => '#6ee7b7'],
                'klaster-3' => ['bg' => '#dbeafe', 'text' => '#1e40af', 'border' => '#93c5fd'],
                'klaster-4' => ['bg' => '#ffedd5', 'text' => '#9a3412', 'border' => '#fdba74'],
                'lintas-klaster' => ['bg' => '#e0f2fe', 'text' => '#0c4a6e', 'border' => '#7dd3fc'],
            ];
            $clusterIcons = [
                'klaster-2' => 'fa-female-pregnant',
                'klaster-3' => 'fa-person',
                'klaster-4' => 'fa-lungs',
                'lintas-klaster' => 'fa-hospital',
            ];
        @endphp
        @foreach($clusters as $index => $cluster)
            @php
                $colors = $clusterColors[$cluster['id']] ?? ['bg' => '#f3f4f6', 'text' => '#374151', 'border' => '#d1d5db'];
                $icon = $cluster['icon'] ?? ($clusterIcons[$cluster['id']] ?? 'fa-circle');
            @endphp
            <button type="button" onclick="showCluster({{ $index }})" id="tab-{{ $index }}"
                    style="padding: 10px 18px; border-radius: 10px; border: 2px solid {{ $colors['border'] }}; background: {{ $colors['bg'] }}; color: {{ $colors['text'] }}; font-weight: 600; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s;">
                <i class="fa-solid {{ $icon }}"></i>
                {{ $cluster['nama'] }}
            </button>
        @endforeach
    </div>

    @foreach($clusters as $index => $cluster)
        @php
            $colors = $clusterColors[$cluster['id']] ?? ['bg' => '#f3f4f6', 'text' => '#374151', 'border' => '#d1d5db'];
            $icon = $cluster['icon'] ?? ($clusterIcons[$cluster['id']] ?? 'fa-circle');
            $layanan = $cluster['layanan'] ?? [];
        @endphp

        <div id="cluster-panel-{{ $index }}" class="cluster-panel" style="display: {{ $index === 0 ? 'block' : 'none' }}; margin-bottom: 24px;">
            <div class="card" style="width: 100%; box-sizing: border-box;">
                {{-- Cluster Header --}}
                <div style="display: flex; align-items: center; gap: 16px; padding: 20px 24px; border-bottom: 1px solid var(--line); background: {{ $colors['bg'] }}; border-radius: 12px 12px 0 0;">
                    <div style="width: 48px; height: 48px; background: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        <i class="fa-solid {{ $icon }}" style="font-size: 22px; color: {{ $colors['text'] }};"></i>
                    </div>
                    <div style="flex: 1;">
                        <input type="text" name="clusters[{{ $index }}][nama]" value="{{ old("clusters.{$index}.nama", $cluster['nama']) }}"
                               style="font-size: 18px; font-weight: 700; color: {{ $colors['text'] }}; border: none; background: transparent; padding: 0; width: 100%; outline: none;"
                               placeholder="Nama Klaster">
                        <input type="hidden" name="clusters[{{ $index }}][id]" value="{{ $cluster['id'] }}">
                        <input type="hidden" name="clusters[{{ $index }}][icon]" value="{{ $cluster['icon'] ?? $icon }}">
                        <input type="hidden" name="clusters[{{ $index }}][warna]" value="{{ $cluster['warna'] ?? 'hijau' }}">
                    </div>
                    <div style="font-size: 12px; color: {{ $colors['text'] }}; opacity: 0.7;">
                        {{ count($layanan) }} layanan
                    </div>
                </div>

                {{-- Services List --}}
                <div style="padding: 20px 24px;" id="layanan-list-{{ $index }}">
                    @foreach($layanan as $lIndex => $layananItem)
                        <div class="layanan-item" style="display: flex; gap: 12px; align-items: flex-start; padding: 14px; background: #f8fafc; border-radius: 10px; margin-bottom: 10px; border: 1px solid var(--line);">
                            <div style="width: 36px; height: 36px; background: {{ $colors['bg'] }}; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                                <i class="fa-solid fa-list" style="font-size: 14px; color: {{ $colors['text'] }};"></i>
                            </div>
                            <div style="flex: 1; display: flex; gap: 12px;">
                                <div style="flex: 2;">
                                    <label style="font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Nama Layanan</label>
                                    <input type="text" name="clusters[{{ $index }}][layanan][{{ $lIndex }}][nama]"
                                           value="{{ old("clusters.{$index}.layanan.{$lIndex}.nama", $layananItem['nama']) }}"
                                           placeholder="Contoh: Pemeriksaan Ibu Hamil"
                                           style="width: 100%; padding: 8px 12px; border: 1px solid var(--line); border-radius: 8px; font-size: 13px; outline: none; transition: border-color 0.2s;"
                                           class="form-input">
                                </div>
                                <div style="flex: 1;">
                                    <label style="font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Jadwal</label>
                                    <input type="text" name="clusters[{{ $index }}][layanan][{{ $lIndex }}][jadwal]"
                                           value="{{ old("clusters.{$index}.layanan.{$lIndex}.jadwal", $layananItem['jadwal']) }}"
                                           placeholder="Contoh: Senin - Sabtu"
                                           style="width: 100%; padding: 8px 12px; border: 1px solid var(--line); border-radius: 8px; font-size: 13px; outline: none; transition: border-color 0.2s;"
                                           class="form-input">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Add Service Button --}}
                <div style="padding: 0 24px 20px;">
                    <button type="button" onclick="addLayanan({{ $index }})"
                            style="padding: 8px 16px; border: 2px dashed {{ $colors['border'] }}; border-radius: 8px; background: transparent; color: {{ $colors['text'] }}; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s; width: 100%; justify-content: center;">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Layanan
                    </button>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Submit Button --}}
    <div class="card" style="width: 100%; box-sizing: border-box; display: flex; justify-content: flex-end; padding: 16px 24px;">
        <button type="submit" class="btn btn-primary" style="padding: 10px 28px; font-size: 14px; font-weight: 600;">
            <i class="fa-solid fa-floppy-disk" style="margin-right: 8px;"></i>
            Simpan Jadwal Pelayanan
        </button>
    </div>
</form>

<script>
    let layananCounters = {};

    function showCluster(index) {
        // Hide all panels
        document.querySelectorAll('.cluster-panel').forEach((panel, i) => {
            panel.style.display = 'none';
        });

        // Reset all tab styles
        document.querySelectorAll('[id^="tab-"]').forEach((tab, i) => {
            if (i === index) {
                tab.style.transform = 'scale(1.02)';
                tab.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
            } else {
                tab.style.transform = '';
                tab.style.boxShadow = '';
            }
        });

        // Show selected panel
        document.getElementById('cluster-panel-' + index).style.display = 'block';
    }

    function addLayanan(clusterIndex) {
        const list = document.getElementById('layanan-list-' + clusterIndex);
        if (!layananCounters[clusterIndex]) {
            layananCounters[clusterIndex] = list.querySelectorAll('.layanan-item').length;
        }
        layananCounters[clusterIndex]++;

        const colors = {
            'klaster-2': ['#d1fae5', '#065f46'],
            'klaster-3': ['#dbeafe', '#1e40af'],
            'klaster-4': ['#ffedd5', '#9a3412'],
            'lintas-klaster': ['#e0f2fe', '#0c4a6e'],
        };

        const clusterId = document.querySelector(`input[name="clusters[${clusterIndex}][id]"]`).value;
        const colorSet = colors[clusterId] || ['#f3f4f6', '#374151'];

        const newItem = document.createElement('div');
        newItem.className = 'layanan-item';
        newItem.innerHTML = `
            <div style="width: 36px; height: 36px; background: ${colorSet[0]}; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                <i class="fa-solid fa-list" style="font-size: 14px; color: ${colorSet[1]};"></i>
            </div>
            <div style="flex: 1; display: flex; gap: 12px;">
                <div style="flex: 2;">
                    <label style="font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Nama Layanan</label>
                    <input type="text" name="clusters[${clusterIndex}][layanan][${layananCounters[clusterIndex]}][nama]"
                           placeholder="Contoh: Pemeriksaan Ibu Hamil"
                           style="width: 100%; padding: 8px 12px; border: 1px solid var(--line); border-radius: 8px; font-size: 13px; outline: none; transition: border-color 0.2s;"
                           class="form-input">
                </div>
                <div style="flex: 1;">
                    <label style="font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Jadwal</label>
                    <input type="text" name="clusters[${clusterIndex}][layanan][${layananCounters[clusterIndex]}][jadwal]"
                           placeholder="Contoh: Senin - Sabtu"
                           style="width: 100%; padding: 8px 12px; border: 1px solid var(--line); border-radius: 8px; font-size: 13px; outline: none; transition: border-color 0.2s;"
                           class="form-input">
                </div>
            </div>
        `;

        list.appendChild(newItem);

        // Scroll to new item
        newItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Initialize counter
    @foreach($clusters as $index => $cluster)
        layananCounters[{{ $index }}] = {{ count($cluster['layanan'] ?? []) }};
    @endforeach
</script>

<style>
    .cluster-panel {
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .form-input:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.1);
    }
</style>
@endsection
