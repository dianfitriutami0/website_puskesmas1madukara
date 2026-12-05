@extends('layouts.admin')

@section('title', 'Berita & Kegiatan')
@section('heading', 'Kelola Berita')
@section('breadcrumb', 'Berita')

@section('content')
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div style="display: flex; align-items: center; gap: 16px;">
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i>
            Berita Baru
        </a>
    </div>
    <p style="font-size: 13px; color: var(--muted);">
        Total: <strong>{{ $news->total() }}</strong> berita
    </p>
</div>

@if ($news->isEmpty())
    <div class="empty-state" style="background: #fff; padding: 60px 24px; border-radius: 16px; border: 1px solid #e2e8f0; text-align: center;">
        <i class="fa-regular fa-newspaper" style="font-size: 48px; color: var(--muted); margin-bottom: 16px;"></i>
        <h3 style="font-size: 18px; color: var(--ink); margin-bottom: 8px;">Belum Ada Berita</h3>
        <p style="font-size: 14px; color: var(--muted); margin-bottom: 20px;">Klik tombol di atas untuk membuat berita pertama.</p>
        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i>
            Buat Berita Baru
        </a>
    </div>
@else
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 84px;">Foto</th>
                    <th>Judul &amp; Ringkasan</th>
                    <th style="width: 115px;">Status</th>
                    <th style="width: 165px;">Waktu Publikasi</th>
                    <th style="width: 170px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($news as $item)
                    @php
                        $isPublished = $item->is_published ?? true;
                        $pubDate = \Carbon\Carbon::parse($item->published_at ?? $item->created_at)
                            ->timezone('Asia/Jakarta');
                    @endphp
                    <tr>
                        <td>
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="thumb" style="width: 68px; height: 48px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div class="thumb" style="width: 68px; height: 48px; border-radius: 8px; background: var(--bg-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-image" style="color: var(--muted);"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <p style="font-weight: 600; color: var(--ink); margin-bottom: 4px; line-height: 1.35;">
                                {{ $item->title }}
                            </p>
                            @if (!empty($item->excerpt))
                                <p style="font-size: 12px; color: #64748b; margin-bottom: 4px; line-height: 1.4;">
                                    {{ \Illuminate\Support\Str::limit($item->excerpt, 95) }}
                                </p>
                            @endif
                            <a href="{{ route('news.show', $item->slug) }}" target="_blank" rel="noopener" style="font-size: 11.5px; color: #047857; text-decoration: none;">
                                <i class="fa-solid fa-arrow-up-right-from-square" style="margin-right: 3px;"></i>
                                /berita/{{ $item->slug }}
                            </a>
                        </td>
                        <td>
                            @if ($isPublished)
                                <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #065f46; background: #d1fae5; padding: 4px 10px; border-radius: 999px;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981;"></span>
                                    Tayang
                                </span>
                            @else
                                <span style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; color: #92400e; background: #fef3c7; padding: 4px 10px; border-radius: 999px;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #f59e0b;"></span>
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td>
                            <div style="font-size: 13px; font-weight: 600; color: var(--ink);">
                                {{ $pubDate->translatedFormat('d M Y') }}
                            </div>
                            <div style="font-size: 11.5px; color: var(--muted);">
                                <i class="fa-regular fa-clock"></i> {{ $pubDate->format('H:i') }} WIB
                            </div>
                        </td>
                        <td style="text-align: center; white-space: nowrap;">
                            <a href="{{ route('admin.news.edit', $item) }}" class="action-link action-edit">
                                <i class="fa-solid fa-pen"></i>
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.news.destroy', $item) }}" style="display: inline;"
                                  onsubmit="return confirm('Hapus berita ini? Tindakan ini tidak dapat dibatalkan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-link action-delete">
                                    <i class="fa-solid fa-trash"></i>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if ($news->hasPages())
        <div class="pagination-wrapper">
            {{ $news->links() }}
        </div>
    @endif
@endif
@endsection