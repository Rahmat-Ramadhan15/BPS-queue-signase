<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    public function index()
    {
        $slides = Slide::orderBy('urutan')->orderBy('id')->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.slides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'in:image,video'],
            'durasi_detik' => ['required', 'integer', 'min:3', 'max:300'],
            'file' => $request->tipe === 'video'
                ? ['required', 'file', 'mimes:mp4', 'max:102400'] // ±100 MB
                : ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'], // ±5 MB
        ]);

        $path = $request->file('file')->store('slides', 'public');
        $urutanTerakhir = Slide::max('urutan') ?? 0;

        Slide::create([
            'judul' => $request->judul,
            'tipe' => $request->tipe,
            'file_path' => $path,
            'durasi_detik' => $request->durasi_detik,
            'urutan' => $urutanTerakhir + 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.slides.index')->with('success', 'Slide berhasil ditambahkan.');
    }

    public function edit(Slide $slide)
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(Request $request, Slide $slide)
    {
        $tipe = $request->input('tipe', $slide->tipe);

        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'in:image,video'],
            'durasi_detik' => ['required', 'integer', 'min:3', 'max:300'],
            'file' => $tipe === 'video'
                ? ['nullable', 'file', 'mimes:mp4', 'max:102400']
                : ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $data = [
            'judul' => $request->judul,
            'tipe' => $tipe,
            'durasi_detik' => $request->durasi_detik,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('file')) {
            if ($slide->file_path && Storage::disk('public')->exists($slide->file_path)) {
                Storage::disk('public')->delete($slide->file_path);
            }
            $data['file_path'] = $request->file('file')->store('slides', 'public');
        }

        $slide->update($data);

        return redirect()->route('admin.slides.index')->with('success', 'Slide berhasil diperbarui.');
    }

    public function destroy(Slide $slide)
    {
        if ($slide->file_path && Storage::disk('public')->exists($slide->file_path)) {
            Storage::disk('public')->delete($slide->file_path);
        }

        $slide->delete();

        return back()->with('success', 'Slide dan file fisiknya berhasil dihapus.');
    }

    public function toggle(Slide $slide)
    {
        $slide->update(['is_active' => ! $slide->is_active]);
        return back()->with('success', 'Status slide diperbarui.');
    }

    public function moveUp(Slide $slide)
    {
        $prev = Slide::where('urutan', '<', $slide->urutan)
            ->orderByDesc('urutan')
            ->first();

        if ($prev) {
            [$slide->urutan, $prev->urutan] = [$prev->urutan, $slide->urutan];
            $slide->save();
            $prev->save();
        }

        return back();
    }

    public function moveDown(Slide $slide)
    {
        $next = Slide::where('urutan', '>', $slide->urutan)
            ->orderBy('urutan')
            ->first();

        if ($next) {
            [$slide->urutan, $next->urutan] = [$next->urutan, $slide->urutan];
            $slide->save();
            $next->save();
        }

        return back();
    }
}
