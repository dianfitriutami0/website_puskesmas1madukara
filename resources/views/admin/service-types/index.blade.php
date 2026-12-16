@extends('layouts.admin')

@section('title', 'Jenis Pelayanan Per Klaster')
@section('heading', 'Jenis Pelayanan Per Klaster')
@section('breadcrumb', 'Jenis Pelayanan')

@section('content')
<style>
    .cluster-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }
    .cluster-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .cluster-tab-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        padding: 7px 15px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .cluster-tab-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: var(--mint);
    }
    .cluster-tab-btn.active {
        background: var(--primary-color);
        color: #ffffff;
        border-color: var(--primary-color);
    }
    .cluster-search {
        position: relative;
        width: 280px;
        max-width: 100%;
    }
    .cluster-search input {
        width: 100%;
        padding: 8px 14px 8px 36px;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        font-size: 13px;
        background: #ffffff;
        outline: none;
    }
    .cluster-search input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.12);
    }
    .cluster-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 13px;
    }
    .admin-cluster-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 1024px) {
        .admin-cluster-grid {
            grid-template-columns: 1fr;
        }
    }
    .admin-cluster-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }
    .admin-cluster-head {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .admin-cluster-meta {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .admin-cluster-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .admin-cluster-badge {
        display: inline-block;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 999px;
        margin-bottom: 3px;
    }
    .admin-cluster-sub {
        display: block;
        font-size: 12px;
        color: var(--muted);
        font-weight: 500;
    }
    .admin-service-list {
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .admin-service-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    .admin-service-row:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    @media (max-width: 600px) {
        .admin-service-row {
            flex-direction: column;
            align-items: flex-start;
        }
    }
    .admin-srv-left {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
        flex: 1;
    }
    .admin-srv-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-top: 6px;
        flex-shrink: 0;
    }
    .admin-srv-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 2px;
    }
    .admin-srv-desc {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.45;
    }
    .admin-srv-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        flex-wrap: wrap;
    }
    .jadwal-pill {
        display: inline-flex;
        border-radius: 7px;
        overflow: hidden;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
    }
    .jadwal-pill .lbl {
        background: #1e3a8a;
        color: #ffffff;
        padding: 4px 8px;
    }
    .jadwal-pill .val {
        background: #fef08a;
        color: #1e293b;
        padding: 4px 10px;
        white-space: nowrap;
    }
    .jadwal-pill.is-24h .lbl {
        background: #047857;
    }
    .jadwal-pill.is-24h .val {
        background: #dcfce7;
        color: #065f46;
    }
</style>

{{-- Header Info --}}
<div class="card" style="margin-bottom: 20px;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 48px; height: 48px; background: var(--mint); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-notes-medical" style="font-size: 20px; color: var(--primary-color);"></i>
            </div>
            <div>
                <p style="font-size: 15px; font-weight: 700; color: var(--ink); margin-bottom: 2px;">Jenis &amp; Jadwal Pelayanan Per Klaster</p>
                <p style="font-size: 13px; color: var(--muted);">
                    Perubahan di sini otomatis memperbarui tampilan di <strong>Beranda</strong> dan halaman publik <strong>Jam &amp; Jenis Pelayanan</strong> ({{ $totalLayanan }} layanan aktif).
                </p>
            </div>
        </div>

        <a href="{{ route('admin.service-types.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Jenis Layanan
        </a>
    </div>
</div>

{{-- Toolbar Filter Klaster & Pencarian --}}
<div class="cluster-toolbar">
    <div class="cluster-tabs">
        <button type="button" class="cluster-tab-btn active" data-cluster-filter="all">Semua Klaster</button>
        @foreach ($clusters as $cluster)
            <button type="button" class="cluster-tab-btn" data-cluster-filter="{{ $cluster['id'] }}">
                {{ $cluster['nama'] }} ({{ count($cluster['items']) }})
            </button>
        @endforeach
    </div>

    <div class="cluster-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="admin-service-search" placeholder="Cari jenis layanan atau jadwal...">
    </div>
</div>

{{-- Grid Klaster --}}
<div class="admin-cluster-grid">
    @foreach ($clusters as $cluster)
        @php $p = $cluster['palette']; @endphp
        <div class="admin-cluster-card" data-cluster-card="{{ $cluster['id'] }}">
            <div class="admin-cluster-head" style="background: linear-gradient(135deg, {{ $p['bg'] }} 0%, #ffffff 100%);">
                <div class="admin-cluster-meta">
                    <div class="admin-cluster-icon" style="background: {{ $p['grad'] }};">
                        <i class="fa-solid {{ $cluster['icon'] }}"></i>
                    </div>
                    <div>
                        <span class="admin-cluster-badge" style="background: {{ $p['grad'] }};">{{ $cluster['nama'] }}</span>
                        <span class="admin-cluster-sub">{{ $cluster['subtitle'] }}</span>
                    </div>
                </div>

                <a href="{{ route('admin.service-types.create', ['cluster' => $cluster['id']]) }}"
                   class="btn btn-sm"
                   style="background: #ffffff; border: 1px solid {{ $p['border'] }}; color: {{ $p['accent'] }}; font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 999px; text-decoration: none;">
                    <i class="fa-solid fa-plus"></i> Tambah
                </a>
            </div>

            <div class="admin-service-list">
                @forelse ($cluster['items'] as $item)
                    @php
                        $is24h = str_contains(strtolower($item['jadwal']), '24 jam');
                        $editParam = $item['db_id'] ?? $item['slug'];
                    @endphp
                    <div class="admin-service-row" data-service-row>
                        <div class="admin-srv-left">
                            <span class="admin-srv-dot" style="background: {{ $p['accent'] }};"></span>
                            <div>
                                <div class="admin-srv-title">{{ $item['nama'] }}</div>
                                <div class="admin-srv-desc">
                                    {{ $item['deskripsi'] ? \Illuminate\Support\Str::limit($item['deskripsi'], 90) : 'Klik Edit untuk menambahkan deskripsi & detail pelayanan.' }}
                                </div>
                            </div>
                        </div>

                        <div class="admin-srv-right">
                            <span class="jadwal-pill {{ $is24h ? 'is-24h' : '' }}">
                                <span class="lbl">Jadwal</span>
                                <span class="val">{{ $item['jadwal'] }}</span>
                            </span>

                            <a href="{{ route('admin.service-types.edit', ['serviceType' => $editParam, 'cluster' => $cluster['id']]) }}"
   class="action-link action-edit"
   title="Edit Layanan">
    <i class="fa-solid fa-pen"></i> Edit
</a>

                            @if ($item['db_id'])
                                <form action="{{ route('admin.service-types.destroy', $item['db_id']) }}"
                                      method="POST"
                                      style="display: inline;"
                                      onsubmit="return confirm('Hapus layanan {{ $item['nama'] }} dari {{ $cluster['nama'] }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-link action-delete" title="Hapus Layanan">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; font-size: 13px; color: var(--muted); padding: 20px 0;">
                        Belum ada layanan di {{ $cluster['nama'] }}. Klik tombol <strong>+ Tambah</strong> di atas.
                    </p>
                @endforelse
            </div>
        </div>
    @endforeach
</div>

<script>
    (function () {
        const tabs = document.querySelectorAll('[data-cluster-filter]');
        const cards = document.querySelectorAll('[data-cluster-card]');
        const searchInput = document.getElementById('admin-service-search');
        let activeCluster = 'all';

        function filterView() {
            const q = (searchInput ? searchInput.value : '').trim().toLowerCase();

            cards.forEach(card => {
                const cid = card.getAttribute('data-cluster-card');
                const matchCluster = activeCluster === 'all' || cid === activeCluster;

                if (!matchCluster) {
                    card.style.display = 'none';
                    return;
                }

                const rows = card.querySelectorAll('[data-service-row]');
                let visibleRows = 0;

                rows.forEach(row => {
                    const matchText = !q || row.innerText.toLowerCase().includes(q);
                    row.style.display = matchText ? '' : 'none';
                    if (matchText) visibleRows++;
                });

                card.style.display = (visibleRows > 0 || !q) ? '' : 'none';
            });
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                activeCluster = tab.getAttribute('data-cluster-filter');
                filterView();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', filterView);
        }
    })();
</script>
@endsection