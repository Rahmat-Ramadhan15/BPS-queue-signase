<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'running_text' => ['required', 'string', 'max:1000'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'running_text'],
            ['value' => $request->running_text]
        );

        Setting::updateOrCreate(
            ['key' => 'queue_panel_enabled'],
            ['value' => $request->boolean('queue_panel_enabled') ? '1' : '0']
        );

        Setting::updateOrCreate(
            ['key' => 'voice_enabled'],
            ['value' => $request->boolean('voice_enabled') ? '1' : '0']
        );

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
