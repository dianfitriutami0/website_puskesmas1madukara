@extends('layouts.admin')

@section('title', 'Sambutan Kepala Puskesmas')
@section('heading', 'Sambutan Kepala Puskesmas')
@section('breadcrumb', 'Sambutan')

@section('content')
{{-- Kartu Info Atas (Senada dengan Slider) --}}
<div class="card" style="margin-bottom: 24px; width: 100%; box-sizing: border-box;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; background: var(--mint); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fa-solid fa-info-circle" style="font-size: 20px; color: var(--primary-color);"></i>
        </div>
        <div>
            <p style="font-size: 14px; color: var(--muted); margin-bottom: 2px;">Informasi Pengaturan</p>
            <p style="font-size: 13px; color: var(--ink);">Perbarui sambutan, identitas pimpinan, dan foto profil yang tampil pada halaman utama website.</p>
        </div>
    </div>
</div>

<form id="sambutan-form" method="POST" action="{{ route('admin.sambutan.update') }}" enctype="multipart/form-data" style="width: 100%; box-sizing: border-box;">
    @csrf
    @method('PUT')

    {{-- Penampung data blade agar tidak menimbulkan error merah pada linter script --}}
    <template id="raw-sambutan-data">{{ old('sambutan', $sambutan->sambutan ?? '') }}</template>

    {{-- Input hidden yang akan dikirim ke backend/controller asli --}}
    <input type="hidden" name="sambutan" id="hidden-sambutan">

    {{-- Layout Grid 2 Kolom Full Width --}}
    <div style="display: grid; grid-template-columns: 360px 1fr; gap: 24px; width: 100%; box-sizing: border-box; align-items: start;">
        
        {{-- Kolom Kiri: Profil & Foto --}}
        <div class="card" style="width: 100%; box-sizing: border-box;">
            <div class="card-header" style="margin-bottom: 16px;">
                <h3 style="font-size: 16px; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-user-tie" style="color: var(--primary-color);"></i>
                    Profil Pimpinan
                </h3>
            </div>

            {{-- Upload Foto --}}
            <div class="form-group">
                <label class="form-label">
                    <i class="fa-solid fa-camera" style="margin-right: 6px; color: var(--muted);"></i>
                    Foto Kepala Puskesmas
                </label>
                @if ($sambutan->foto)
                    <div style="margin-bottom: 16px; border-radius: var(--radius-sm); overflow: hidden; height: 260px; width: 100%; border: 1px solid var(--line);">
                        <img src="{{ asset('storage/' . $sambutan->foto) }}" alt="Foto Kepala Puskesmas"
                             style="width: 100%; height: 100%; object-fit: cover; object-position: top;">
                    </div>
                @else
                    <div style="margin-bottom: 16px; height: 220px; background: var(--bg-light); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; border: 2px dashed var(--line); text-align: center; color: var(--muted);">
                        <div>
                            <i class="fa-solid fa-user" style="font-size: 40px; margin-bottom: 8px; opacity: 0.5;"></i>
                            <p style="font-size: 13px;">Belum ada foto</p>
                        </div>
                    </div>
                @endif
                <input type="file" name="foto" accept="image/*" class="form-input" style="padding: 10px;">
                <p class="form-hint">Format JPG/PNG/WebP, maks 2 MB. Kosongkan jika tidak diganti.</p>
            </div>

            {{-- Nama Lengkap --}}
            <div class="form-group">
                <label class="form-label">
                    <i class="fa-solid fa-user" style="margin-right: 6px; color: var(--muted);"></i>
                    Nama Lengkap
                </label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $sambutan->nama_lengkap) }}" required
                       placeholder="Contoh: dr. John Doe"
                       class="form-input">
            </div>

            {{-- Gelar --}}
            <div class="form-group">
                <label class="form-label">
                    <i class="fa-solid fa-certificate" style="margin-right: 6px; color: var(--muted);"></i>
                    Gelar
                </label>
                <input type="text" name="gelar" value="{{ old('gelar', $sambutan->gelar) }}"
                       placeholder="Contoh: M.Kes"
                       class="form-input">
            </div>

            {{-- Jabatan --}}
            <div class="form-group">
                <label class="form-label">
                    <i class="fa-solid fa-briefcase" style="margin-right: 6px; color: var(--muted);"></i>
                    Jabatan
                </label>
                <input type="text" name="jabatan" value="{{ old('jabatan', $sambutan->jabatan) }}" required
                       placeholder="Contoh: Kepala Puskesmas Madukara 1"
                       class="form-input">
            </div>
        </div>

        {{-- Kolom Kanan: Kutipan Khusus & Sambutan Lengkap --}}
        <div class="card" style="width: 100%; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between; min-height: 100%;">
            <div>
                <div class="card-header" style="margin-bottom: 16px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-pen-nib" style="color: var(--primary-color);"></i>
                        Teks & Kutipan
                    </h3>
                </div>

                {{-- Kolom Tersendiri Khusus Quote Card --}}
                <div class="form-group" style="background: #f8fafc; border: 1px solid var(--line); border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                    <label class="form-label" style="display: flex; align-items: center; gap: 6px; color: var(--primary-color); font-weight: 700;">
                        <i class="fa-solid fa-quote-left"></i>
                        Kutipan Khusus / Motto (Quote Card)
                    </label>
                    <textarea id="ui-quote" rows="2"
                              placeholder="Masukkan kalimat penting/motto yang ingin disorot..."
                              class="form-input" style="background: #ffffff; resize: vertical;"></textarea>
                    <p class="form-hint" style="margin-top: 6px; color: var(--muted);">
                        Kalimat di kolom ini otomatis tampil dalam kotak kutipan di halaman depan (opsional).
                    </p>
                </div>

                {{-- Kolom Teks Sambutan Lengkap --}}
                <div class="form-group">
                    <label class="form-label" style="display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-align-left" style="color: var(--muted);"></i>
                        Isi Sambutan Lengkap
                    </label>
                    <textarea id="ui-body" rows="12" required
                              placeholder="Tuliskan isi sambutan lengkap per paragraf di sini..."
                              class="form-input" style="line-height: 1.6; resize: vertical;"></textarea>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; padding-top: 16px; border-top: 1px solid var(--line); margin-top: 24px;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 24px; font-size: 14px;">
                    <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i>
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rawTemplate = document.getElementById('raw-sambutan-data');
    const rawText = rawTemplate ? rawTemplate.textContent : '';
    const quoteInput = document.getElementById('ui-quote');
    const bodyInput = document.getElementById('ui-body');
    const form = document.getElementById('sambutan-form');
    const hiddenSambutan = document.getElementById('hidden-sambutan');

    // Pisahkan baris yang memiliki tanda '>' ke kolom kutipan
    const lines = rawText.split('\n');
    const quoteLines = [];
    const bodyLines = [];

    lines.forEach(line => {
        if (line.trim().startsWith('>')) {
            quoteLines.push(line.trim().replace(/^>\s*/, ''));
        } else {
            bodyLines.push(line);
        }
    });

    quoteInput.value = quoteLines.join('\n');
    bodyInput.value = bodyLines.join('\n').trim();

    // Gabungkan kembali tanda '>' saat tombol simpan ditekan
    form.addEventListener('submit', function () {
        let finalResult = '';
        const quoteVal = quoteInput.value.trim();
        const bodyVal = bodyInput.value.trim();

        if (quoteVal) {
            finalResult += '> ' + quoteVal + '\n\n';
        }
        finalResult += bodyVal;

        hiddenSambutan.value = finalResult;
    });
});
</script>
@endsection