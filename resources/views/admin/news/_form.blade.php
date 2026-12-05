@php
    $isEdit = isset($news) && $news->exists;
    $existingImg = ($isEdit && !empty($news->image))
        ? asset('storage/' . ltrim($news->image, '/'))
        : null;
    $defaultDate = old('published_at', $isEdit && $news->published_at
        ? \Carbon\Carbon::parse($news->published_at)->format('Y-m-d\TH:i')
        : now()->format('Y-m-d\TH:i'));
@endphp

<style>
    .news-admin-grid {
        display: grid;
        grid-template-columns: 1.65fr 1fr;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 960px) {
        .news-admin-grid { grid-template-columns: 1fr; }
    }
    .news-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
    }
    .news-panel-title {
        font-size: 14px;
        font-weight: 700;
        color: #047857;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding-bottom: 10px;
        margin-bottom: 16px;
        border-bottom: 1.5px solid #ecfdf5;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .field-hint {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
        line-height: 1.5;
    }
    .upload-dropzone {
        border: 2px dashed #a7f3d0;
        background: #f0fdf4;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .upload-dropzone:hover {
        border-color: #047857;
        background: #ecfdf5;
    }
    .preview-frame {
        margin-top: 14px;
        aspect-ratio: 16 / 10;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .preview-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .status-radio-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .status-option {
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        background: #fff;
    }
    .status-option:has(input:checked) {
        border-color: #047857;
        background: #ecfdf5;
        color: #065f46;
    }
</style>

<div class="news-admin-grid">
    {{-- KOLOM KIRI: KONTEN UTAMA BERITA --}}
    <div class="news-panel">
        <div class="news-panel-title">
            <i class="fa-solid fa-pen-nib"></i> Konten Berita &amp; Artikel
        </div>

        <div class="form-group">
            <label class="form-label" for="news-title">Judul Berita <span style="color:#ef4444;">*</span></label>
            <input type="text"
                   id="news-title"
                   name="title"
                   class="form-input"
                   value="{{ old('title', $news->title ?? '') }}"
                   placeholder="Contoh: Pelayanan Posyandu Balita & Lansia Desa Madukara Bulan Ini"
                   required>
            <span class="field-hint">Gunakan judul yang jelas, informatif, dan menarik perhatian pembaca.</span>
        </div>

        <div class="form-group">
            <label class="form-label" for="news-excerpt">Ringkasan Singkat (Lead / Excerpt)</label>
            <textarea id="news-excerpt"
                      name="excerpt"
                      class="form-input"
                      rows="3"
                      placeholder="Tuliskan 1–2 kalimat ringkasan berita yang akan tampil pada kartu pratinjau halaman depan...">{{ old('excerpt', $news->excerpt ?? '') }}</textarea>
            <span class="field-hint">Opsional. Jika dikosongkan, sistem otomatis mengambil potongan awal dari isi berita.</span>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label" for="news-content">Isi Lengkap Berita <span style="color:#ef4444;">*</span></label>
            <textarea id="news-content"
                      name="content"
                      class="form-input"
                      rows="13"
                      placeholder="Tuliskan kronologi kegiatan, waktu, tempat, tujuan, serta informasi lengkap berita di sini..."
                      required>{{ old('content', $news->content ?? '') }}</textarea>
            <span class="field-hint">Gunakan paragraf yang rapi agar mudah dibaca masyarakat melalui komputer maupun ponsel.</span>
        </div>
    </div>

    {{-- KOLOM KANAN: FOTO SAMPUL & PENGATURAN PUBLIKASI --}}
    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="news-panel">
            <div class="news-panel-title">
                <i class="fa-solid fa-image"></i> Foto Sampul Berita
            </div>

            <label for="news-image-input" class="upload-dropzone" style="display: block;">
                <i class="fa-solid fa-cloud-arrow-up" style="font-size: 26px; color: #047857; margin-bottom: 6px;"></i>
                <div style="font-size: 13.5px; font-weight: 700; color: #065f46;">Klik untuk Memilih Foto Berita</div>
                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px;">JPG, PNG, atau WEBP &bull; Rasio ideal 16:10 (Maks. 4 MB)</div>
                <input type="file"
                       id="news-image-input"
                       name="image"
                       accept="image/jpeg,image/png,image/webp"
                       style="display: none;">
            </label>

            <div class="preview-frame">
                <img id="news-image-preview"
                     src="{{ $existingImg ?? '' }}"
                     alt="Pratinjau Foto Berita"
                     style="{{ $existingImg ? '' : 'display:none;' }}">
                @if (!$existingImg)
                    <div id="news-image-empty" style="text-align: center; color: #94a3b8; font-size: 12.5px; padding: 16px;">
                        <i class="fa-regular fa-image" style="font-size: 24px; display: block; margin-bottom: 6px;"></i>
                        Belum ada foto dipilih
                    </div>
                @endif
            </div>
        </div>

        <div class="news-panel">
            <div class="news-panel-title">
                <i class="fa-solid fa-sliders"></i> Pengaturan Publikasi
            </div>

            <div class="form-group">
                <label class="form-label">Status Penayangan</label>
                @php $pubStatus = old('is_published', $isEdit ? ($news->is_published ? '1' : '0') : '1'); @endphp
                <div class="status-radio-group">
                    <label class="status-option">
                        <input type="radio" name="is_published" value="1" {{ (string)$pubStatus === '1' ? 'checked' : '' }}>
                        <span><i class="fa-solid fa-globe" style="color:#047857;"></i> Tayangkan</span>
                    </label>
                    <label class="status-option">
                        <input type="radio" name="is_published" value="0" {{ (string)$pubStatus === '0' ? 'checked' : '' }}>
                        <span><i class="fa-solid fa-file-pen" style="color:#64748b;"></i> Draft</span>
                    </label>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
        <label class="form-label" for="news-published-at" style="margin-bottom: 0;">
            Tanggal &amp; Waktu Publikasi
        </label>
        <span id="realtime-clock-badge"
              style="font-size: 11px; font-weight: 700; color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 2px 9px; border-radius: 999px;">
            {{ $isEdit ? 'Mode Manual' : 'Real-time Aktif' }}
        </span>
    </div>

    <input type="datetime-local"
           id="news-published-at"
           name="published_at"
           class="form-input"
           value="{{ $defaultDate }}"
           data-is-edit="{{ $isEdit ? '1' : '0' }}">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; gap: 8px;">
        <span class="field-hint" style="margin-top: 0;">
            Otomatis mengikuti jam sekarang &amp; tetap bisa Anda ubah manual.
        </span>
        <button type="button"
                id="reset-now-btn"
                style="font-size: 11.5px; font-weight: 600; color: #047857; background: none; border: none; cursor: pointer; text-decoration: underline; white-space: nowrap;">
            Gunakan Sekarang
        </button>
    </div>
</div>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 12px 18px; font-size: 14px;">
                <i class="fa-solid fa-save"></i> {{ $isEdit ? 'Simpan Perubahan Berita' : 'Publikasikan Berita' }}
            </button>
            <a href="{{ route('admin.news.index') }}" class="btn" style="background: #e2e8f0; color: #334155; padding: 12px 16px;">
                Batal
            </a>
        </div>
    </div>
</div>

<script>
    document.getElementById('news-image-input')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const preview = document.getElementById('news-image-preview');
        const empty = document.getElementById('news-image-empty');
        const reader = new FileReader();
        reader.onload = function (ev) {
            if (preview) {
                preview.src = ev.target.result;
                preview.style.display = 'block';
            }
            if (empty) empty.style.display = 'none';
        };
        reader.readAsDataURL(file);
    });

    
    (function () {
        const dtInput   = document.getElementById('news-published-at');
        const badge     = document.getElementById('realtime-clock-badge');
        const resetBtn  = document.getElementById('reset-now-btn');
        if (!dtInput) return;

        let isManual = dtInput.getAttribute('data-is-edit') === '1';

        function formatNowLocal() {
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
        }

        function syncRealtime() {
            if (isManual) return;
            dtInput.value = formatNowLocal();
        }

        // Hentikan auto-update begitu admin mengubah tanggal/jam secara manual
        ['input', 'change', 'focus'].forEach(evt => {
            dtInput.addEventListener(evt, () => {
                isManual = true;
                if (badge) {
                    badge.textContent = 'Diubah Manual';
                    badge.style.color = '#92400e';
                    badge.style.background = '#fef3c7';
                    badge.style.borderColor = '#fde68a';
                }
            });
        });

        // Tombol untuk mengembalikan ke jam real-time sekarang
        resetBtn?.addEventListener('click', () => {
            isManual = false;
            syncRealtime();
            if (badge) {
                badge.textContent = 'Real-time Aktif';
                badge.style.color = '#047857';
                badge.style.background = '#ecfdf5';
                badge.style.borderColor = '#a7f3d0';
            }
        });

        syncRealtime();
        setInterval(syncRealtime, 1000);
    })();

</script>