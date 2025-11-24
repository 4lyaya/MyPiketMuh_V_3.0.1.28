<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function styleUpdate(Request $request)
    {
        $setting = Setting::first();

        $data = $request->validate([
            'site_title' => 'required|string|max:100',
            'site_description' => 'nullable|string',
            'site_logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('site_logo')) {
            $data['site_logo'] = $request->file('site_logo')->store('logos', 'public');
        }

        $setting->update($data);

        return back()->with('success', 'Updated successfully.');
    }

    public function about()
    {
        // Data aplikasi (bisa juga pindahkan ke config jika ingin lebih rapi)
        $app = [
            'nama' => config('app.name', 'MyPiketMu'),
            'versi' => '1.0.0',
            'deskripsi' => 'Aplikasi manajemen absensi dan penggantian guru secara daring.',
            'developer' => 'Tim IT SMK Muhammadiyah 6 Rogojampi',
            'tahun' => date('Y'),
            'logo' => asset('images/school-logo.png'),
        ];

        return view('admin.settings.about', compact('app'));
    }

    public function updateTheme(Request $request)
    {
        $request->validate(['theme' => 'required|in:light,dark']);
        session(['theme' => $request->theme]);
        return back()->with('success', 'Tema diperbarui.');
    }

    public function updateDateFormat(Request $request)
    {
        $request->validate(['date_format' => 'required|in:d-m-Y,Y-m-d,d/m/Y,Y/m/d']);
        session(['date_format' => $request->date_format]);
        return back()->with('success', 'Format tanggal diperbarui.');
    }
}
