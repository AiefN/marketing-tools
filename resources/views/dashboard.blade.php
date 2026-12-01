@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Dashboard</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola dan pantau pembuatan materi video marketing Anda.</p>
        </div>
        <a href="{{ route('videos.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm shadow-blue-500/20 active:scale-[0.99] self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Buat Video Baru</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-1">
            <div class="text-xs font-semibold text-slate-500">Total Proyek Video</div>
            <div class="text-2xl font-black text-slate-900 tracking-tight mt-1">{{ $stats['total_videos'] }}</div>
            <div class="text-[11px] text-slate-400 font-medium">Semua konsep video tersimpan</div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-1">
            <div class="text-xs font-semibold text-slate-500">Video Selesai Render</div>
            <div class="text-2xl font-black text-emerald-600 tracking-tight mt-1">{{ $stats['completed_videos'] }}</div>
            <div class="text-[11px] text-slate-400 font-medium">File MP4 siap unduh</div>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-1">
            <div class="text-xs font-semibold text-slate-500">Dalam Antrean Render</div>
            <div class="text-2xl font-black text-amber-600 tracking-tight mt-1">{{ $stats['active_queue'] }}</div>
            <div class="text-[11px] text-slate-400 font-medium">Remotion engine standby</div>
        </div>
    </div>

    @if(count($recentVideos) > 0)
    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden p-5 space-y-3">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-sm font-extrabold text-slate-900">Proyek Video Terbaru</h2>
            <a href="{{ route('videos.index') }}" class="text-xs text-blue-600 hover:text-blue-800 font-semibold underline">
                Lihat Semua Riwayat &rarr;
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200/80">
                    <tr>
                        <th class="px-4 py-2.5 font-bold">Judul Video</th>
                        <th class="px-4 py-2.5 font-bold">Template</th>
                        <th class="px-4 py-2.5 font-bold">Rasio</th>
                        <th class="px-4 py-2.5 font-bold">Status</th>
                        <th class="px-4 py-2.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($recentVideos as $v)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-4 py-3 font-semibold text-slate-900">
                            <div>{{ $v['title'] }}</div>
                            <div class="text-[11px] text-slate-400 font-normal">{{ $v['product'] }}</div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $v['template'] }}</td>
                        <td class="px-4 py-3 font-mono text-slate-500">{{ $v['format'] }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                Selesai
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ $v['video_url'] ?? '/videos/sample-rendered.mp4' }}" download 
                               class="inline-flex items-center gap-1 px-3 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 rounded-lg font-bold text-xs transition shadow-2xs">
                                Unduh MP4
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white border border-slate-200/90 rounded-2xl p-10 text-center shadow-xs space-y-3">
        <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-2xs">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
        </div>
        <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Belum Ada Video Marketing</h2>
        <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
            Anda belum memiliki riwayat video. Silakan mulai buat konsep video marketing Anda dengan mengisi informasi produk, target audiens, dan preferensi visual.
        </p>
        <div class="pt-2">
            <a href="{{ route('videos.create') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm shadow-blue-500/20 active:scale-[0.99]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Buat Konsep Video Baru</span>
            </a>
        </div>
    </div>
    @endif

</div>
@endsection
