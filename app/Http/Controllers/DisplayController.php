<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Slide;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DisplayController extends Controller
{
    public function index()
    {
        return view('display.index');
    }

    public function slides(): JsonResponse
    {
        $slides = Slide::where('is_active', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(function ($slide) {
                /** @var Slide $slide */
                return [
                    'id' => $slide->id,
                    'judul' => $slide->judul,
                    'tipe' => $slide->tipe,
                    'url' => asset('storage/' . $slide->file_path),
                    'durasi_detik' => $slide->durasi_detik,
                    'urutan' => $slide->urutan,
                ];
            });

        return response()->json($slides);
    }

    public function state(): JsonResponse
    {
        $settings = Setting::pluck('value', 'key');

        return response()->json([
            'running_text' => $settings['running_text'] ?? 'Selamat datang di PST BPS Kabupaten Tolitoli.',
            'queue_panel_enabled' => ($settings['queue_panel_enabled'] ?? '0') === '1',
            'voice_enabled' => ($settings['voice_enabled'] ?? '0') === '1',
            'server_time' => now('Asia/Makassar')->toIso8601String(),
        ]);
    }
}
