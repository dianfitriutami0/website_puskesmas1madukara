@extends('layouts.admin')

@section('title', 'Pengaturan WBS')
@section('heading', 'Whistleblowing System (WBS)')
@section('breadcrumb', 'Pengaduan / WBS')

@section('content')
<form action="{{ route('admin.complaint-wbs.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card" style="margin-bottom:24px;">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-shield-halved"></i> Pengaturan Kanal Lapor Korupsi / WBS</h2>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Link Form / Kanal Lapor Korupsi (WBS) *</label>
                <input type="url" name="wbs_form_url" class="form-input"
                       value="{{ old('wbs_form_url', $settings['wbs_form_url'] ?? 'https://www.lapor.go.id/instansi/pemerintah-kabupaten-banjarnegara') }}"
                       placeholder="https://..." required>
                <p class="form-hint">Tautan tujuan saat masyarakat mengklik tombol Lapor WBS / Anti Korupsi.</p>
            </div>

            <div class="form-group">
                <label class="form-label">URL SP4N LAPOR!</label>
                <input type="url" name="span_lapor_url" class="form-input"
                       value="{{ old('span_lapor_url', $settings['span_lapor_url'] ?? 'https://www.lapor.go.id/instansi/pemerintah-kabupaten-banjarnegara') }}"
                       placeholder="https://www.lapor.go.id/...">
            </div>

            <div class="form-group">
                <label class="form-label">Teks Keterangan Tombol WBS</label>
                <input type="text" name="wbs_btn_sub" class="form-input"
                       value="{{ old('wbs_btn_sub', $settings['wbs_btn_sub'] ?? 'Laporkan indikasi pelanggaran atau korupsi') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Teks Highlight / Badge WBS</label>
                <input type="text" name="wbs_btn_highlight" class="form-input"
                       value="{{ old('wbs_btn_highlight', $settings['wbs_btn_highlight'] ?? 'Rahasia & Terlindungi') }}">
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:flex-end;">
        <button type="submit" class="btn btn-primary" style="padding:14px 32px; font-size:14px;">
            <i class="fa-solid fa-save"></i> Simpan Pengaturan WBS
        </button>
    </div>
</form>
@endsection