@extends('layouts.admin')

@section('title', 'Edit Jenis Pelayanan')
@section('heading', 'Edit Jenis Pelayanan')
@section('breadcrumb', 'Jenis Pelayanan / Edit')

@section('content')
<div class="card" style="max-width: 820px;">
    <form action="{{ route('admin.service-types.update', $serviceType) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="cluster_id" style="display:block; font-weight:600; margin-bottom:6px;">Klaster Pelayanan <span style="color:#dc2626;">*</span></label>
            <select name="cluster_id" id="cluster_id" class="form-control" required>
                @foreach ($clusters as $c)
                    <option value="{{ $c['id'] }}" {{ old('cluster_id', $currentCluster) === $c['id'] ? 'selected' : '' }}>
                        {{ $c['nama'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
            <div class="form-group">
                <label for="nama" style="display:block; font-weight:600; margin-bottom:6px;">Nama Jenis Layanan <span style="color:#dc2626;">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $serviceType->nama) }}" required>
            </div>

            <div class="form-group">
                <label for="jadwal" style="display:block; font-weight:600; margin-bottom:6px;">Jadwal Pelayanan <span style="color:#dc2626;">*</span></label>
                <input type="text" name="jadwal" id="jadwal" class="form-control" value="{{ old('jadwal', $jadwal) }}" placeholder="Contoh: Senin - Sabtu" required>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="deskripsi" style="display:block; font-weight:600; margin-bottom:6px;">Deskripsi Singkat (Tampil di Kartu Layanan)</label>
            <textarea name="deskripsi" id="deskripsi" rows="2" class="form-control">{{ old('deskripsi', $serviceType->deskripsi) }}</textarea>
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="konten" style="display:block; font-weight:600; margin-bottom:6px;">Detail Informasi / Persyaratan / Alur Pelayanan (Tampil Saat Layanan Diklik)</label>
            <textarea name="konten" id="konten" rows="6" class="form-control">{{ old('konten', $serviceType->konten) }}</textarea>
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="status" value="1" {{ old('status', $serviceType->status) ? 'checked' : '' }}>
                <span>Aktifkan halaman detail layanan saat diklik di halaman publik</span>
            </label>
        </div>

        <div style="display: flex; align-items: center; gap: 12px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.service-types.index') }}" class="btn" style="background:#f1f5f9; color:#334155;">Batal</a>
        </div>
    </form>
</div>
@endsection