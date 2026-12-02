@extends('layouts.admin')

@section('title', 'Video Edukasi')
@section('heading', 'Video Edukasi Kesehatan')
@section('breadcrumb', 'Video Edukasi')

@section('content')
<div class="grid grid-2" style="grid-template-columns: 1fr 1.6fr; align-items: start;">
    {{-- Form Tambah Video --}}
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-brands fa-youtube"></i> Tambah Video YouTube</h2>
        </div>
        <form action="{{ route('admin.videos.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Judul Video *</label>
                <input type="text" name="title" class="form-control form-input" placeholder="Contoh: Inovasi Etika Puskesmas Madukara 1" required>
            </div>
            <div class="form-group">
                <label class="form-label">Link URL YouTube *</label>
                <input type="url" name="youtube_url" class="form-control form-input" placeholder="https://www.youtube.com/watch?v=..." required>
                <p class="form-hint">Thumbnail video akan diambil otomatis dari YouTube.</p>
            </div>
            <div class="form-group">
                <label class="form-label">Urutan Tampil</label>
                <input type="number" name="sort_order" class="form-input" value="0" min="0">
            </div>
            <div class="form-group">
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="is_featured" value="1">
                    <span>Jadikan <strong>Video Utama</strong> (tampil besar di sisi kiri)</span>
                </label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                <i class="fa-solid fa-plus"></i> Simpan Video
            </button>
        </form>
    </div>

    {{-- Daftar Video --}}
    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-list"></i> Daftar Video Edukasi</h2>
        </div>
        @if($videos->isEmpty())
            <div class="empty-state">
                <i class="fa-brands fa-youtube"></i>
                <p>Belum ada video edukasi yang ditambahkan.</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Thumbnail</th>
                            <th>Judul &amp; Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $video)
                            <tr>
                                <td>
                                    @if($video->youtube_id)
                                        <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/mqdefault.jpg" class="thumb thumb-lg" alt="Thumb">
                                    @else
                                        <span class="badge badge-warning">URL Invalid</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight:600; margin-bottom:4px;">{{ $video->title }}</div>
                                    <a href="{{ $video->youtube_url }}" target="_blank" style="font-size:12px; color:var(--primary-color);">{{ $video->youtube_url }}</a>
                                    <div style="margin-top:6px;">
                                        @if($video->is_featured)
                                            <span class="badge badge-primary">Video Utama (Kiri)</span>
                                        @else
                                            <span class="badge" style="background:#f1f5f9; color:#475569;">Playlist Kanan (Urutan: {{ $video->sort_order }})</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                        @if(!$video->is_featured)
                                            <form action="{{ route('admin.videos.update', $video) }}" method="POST">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="title" value="{{ $video->title }}">
                                                <input type="hidden" name="youtube_url" value="{{ $video->youtube_url }}">
                                                <input type="hidden" name="sort_order" value="{{ $video->sort_order }}">
                                                <input type="hidden" name="is_featured" value="1">
                                                <button type="submit" class="action-link action-edit" title="Jadikan Video Utama">
                                                    <i class="fa-solid fa-star"></i> Utama
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" onsubmit="return confirm('Hapus video ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="action-link action-delete" style="border:none;">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection