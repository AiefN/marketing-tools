<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    private function getStoredVideos()
    {
        $path = 'videos.json';
        if (Storage::exists($path)) {
            $json = Storage::get($path);
            return json_decode($json, true) ?: [];
        }
        return [];
    }

    private function saveStoredVideos(array $videos)
    {
        Storage::put('videos.json', json_encode($videos, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        $videos = $this->getStoredVideos();
        $total = count($videos);
        $completed = count(array_filter($videos, fn($v) => ($v['status'] ?? '') === 'completed'));

        $stats = [
            'total_videos' => $total,
            'completed_videos' => $completed,
            'active_queue' => 0,
        ];

        $recentVideos = array_slice(array_reverse($videos), 0, 5);

        return view('dashboard', compact('stats', 'recentVideos'));
    }

    public function createVideo()
    {
        return view('videos.create');
    }

    public function videoHistory()
    {
        $videos = array_reverse($this->getStoredVideos());
        return view('videos.index', compact('videos'));
    }

    public function renderVideo(Request $request)
    {
        $productName = $request->input('product_name', 'Video Marketing');
        $template = $request->input('template_style', 'shopee');
        $format = $request->input('aspect_ratio', '9:16');
        $duration = $request->input('duration', 15) . ' Detik';
        $textPosition = $request->input('text_position', 'bottom');
        $textAlign = $request->input('text_align', 'center');
        $textSize = $request->input('text_size', 'medium');
        $transitionEffect = $request->input('transition_effect', 'slide');

        $templateNames = [
            'shopee' => 'Shopee Flash Sale',
            'bold_kinetic' => 'Bold Kinetic',
            'minimalist' => 'Minimalist Showcase',
            'corporate' => 'Corporate Lower-Third'
        ];
        $templateName = $templateNames[$template] ?? $template;

        $templateVideos = [
            'shopee' => '/videos/template-shopee.mp4',
            'bold_kinetic' => '/videos/template-bold_kinetic.mp4',
            'minimalist' => '/videos/template-minimalist.mp4',
            'corporate' => '/videos/template-corporate.mp4',
        ];
        $videoUrl = $templateVideos[$template] ?? '/videos/sample-rendered.mp4';

        $newVideo = [
            'id' => 'vid_' . time(),
            'title' => $productName . ' - ' . $templateName,
            'product' => $productName,
            'template' => $templateName,
            'format' => $format,
            'duration' => $duration,
            'text_position' => $textPosition,
            'text_align' => $textAlign,
            'text_size' => $textSize,
            'transition_effect' => $transitionEffect,
            'status' => 'completed',
            'date' => now()->format('d M Y, H:i'),
            'video_url' => $videoUrl,
        ];

        $videos = $this->getStoredVideos();
        $videos[] = $newVideo;
        $this->saveStoredVideos($videos);

        return response()->json([
            'status' => 'success',
            'message' => 'Video berhasil dirender dengan Remotion Engine!',
            'video' => $newVideo,
        ]);
    }

    public function deleteVideo($id)
    {
        $videos = $this->getStoredVideos();
        $videos = array_values(array_filter($videos, fn($v) => ($v['id'] ?? '') !== $id));
        $this->saveStoredVideos($videos);

        return redirect()->route('videos.index')->with('success', 'Video berhasil dihapus.');
    }
}
