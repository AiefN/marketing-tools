@extends('layouts.app')

@section('title', 'Riwayat Video')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Riwayat Video</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar semua proyek video marketing yang telah dibuat.</p>
        </div>
        <a href="{{ route('videos.create') }}" class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm shadow-blue-500/20 active:scale-[0.99] self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Buat Video Baru</span>
        </a>
    </div>

    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 border-b border-slate-200/80">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Judul Video</th>
                        <th class="px-5 py-3.5 font-bold">Template</th>
                        <th class="px-5 py-3.5 font-bold">Rasio</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold">Dibuat Pada</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($videos as $video)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5 font-semibold text-slate-900">
                            <div>{{ $video['title'] }}</div>
                            <div class="text-[11px] text-slate-400 font-normal">{{ $video['product'] }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-600">
                            {{ $video['template'] }}
                        </td>
                        <td class="px-5 py-3.5 font-mono text-slate-500">
                            {{ $video['format'] }}
                        </td>
                        <td class="px-5 py-3.5">
                            @if($video['status'] === 'completed')
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    Selesai
                                </span>
                            @elseif($video['status'] === 'rendering')
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
                                    Diproses
                                </span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 font-mono text-[11px]">
                            {{ $video['date'] }}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1.5 whitespace-nowrap">
                                @if($video['status'] === 'completed')
                                    <a href="{{ $video['video_url'] ?? '/videos/sample-rendered.mp4' }}" download 
                                       class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 rounded-lg font-bold text-xs whitespace-nowrap transition shadow-2xs">
                                        Unduh MP4
                                    </a>
                                    <form action="{{ route('videos.destroy', $video['id']) }}" method="POST" class="inline" onsubmit="return confirm('Hapus video ini dari riwayat?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 rounded-lg font-bold text-xs transition shadow-2xs">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 font-medium">Sedang render...</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                            <div class="max-w-xs mx-auto space-y-2">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto text-slate-400 shadow-2xs">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                                <div class="font-bold text-slate-800 text-sm">Belum ada riwayat video</div>
                                <div class="text-xs text-slate-400">Video yang Anda buat dan render nantinya akan muncul di daftar ini.</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
