@extends('layouts.admin')

@section('title', 'Tambah Jenis Pelayanan')
@section('heading', 'Tambah Jenis Pelayanan')
@section('breadcrumb', 'Jenis Pelayanan / Tambah')

@section('content')
<div class="card" style="max-width: 820px;">
    <form action="{{ route('admin.service-types.store') }}" method="POST">
        @csrf

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="cluster_id" style="display:block; font-weight:600; margin-bottom:6px;">Pilih Klaster <span style="color:#dc2626;">*</span></label>
            <select name="cluster_id" id="cluster_id" class="form-control" required>
                @foreach ($clusters as $c)
                    <option value="{{ $c['id'] }}" {{ old('cluster_id', $selectedClusterId) === $c['id'] ? 'selected' : '' }}>
                        {{ $c['nama'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
            <div class="form-group">
                <label for="nama" style="display:block; font-weight:600; margin-bottom:6px;">Nama Jenis Layanan <span style="color:#dc2626;">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Pemeriksaan Ibu Hamil dan Nifas" required>
            </div>

            <div class="form-group">
                <label for="jadwal" style="display:block; font-weight:600; margin-bottom:6px;">Jadwal Pelayanan <span style="color:#dc2626;">*</span></label>
                <input type="text" name="jadwal" id="jadwal" class="form-control" value="{{ old('jadwal', 'Senin - Sabtu') }}" placeholder="Contoh: Senin - Sabtu / Setiap Rabu / Setiap Hari 24 Jam" required>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="deskripsi" style="display:block; font-weight:600; margin-bottom:6px;">Deskripsi Singkat (Tampil di Kartu Layanan)</label>
            <textarea name="deskripsi" id="deskripsi" rows="2" class="form-control" placeholder="Ringkasan singkat mengenai jenis pelayanan ini...">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="konten" style="display:block; font-weight:600; margin-bottom:6px;">Detail Informasi / Persyaratan / Alur Pelayanan (Tampil Saat Layanan Diklik)</label>
            <textarea name="konten" id="konten" rows="6" class="form-control" placeholder="Tuliskan penjelasan lengkap, persyaratan berkas, atau prosedur pelayanan...">{{ old('konten') }}</textarea>
        </div>

        <div style="display: flex; align-items: center; gap: 12px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Simpan Jenis Layanan
            </button>
            <a href="{{ route('admin.service-types.index') }}" class="btn" style="background:#f1f5f9; color:#334155;">Batal</a>
        </div>
    </form>
</div>
@endsection