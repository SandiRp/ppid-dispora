<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilSetting;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilSettingController extends Controller
{
    public const ALLOWED_KEYS = ['profil_ppid', 'visi_misi', 'struktur', 'maklumat'];

    // Menampilkan halaman kelola konten profil di admin
    public function index()
    {
        $settings = ProfilSetting::all()->keyBy('key');
        return view('pages.admin.profil_setting.index', compact('settings'));
    }

    // Memperbarui konten profil tertentu
    public function update(Request $request, $key)
    {
        if (!in_array($key, self::ALLOWED_KEYS, true)) {
            abort(404, 'Bagian profil tidak ditemukan.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $setting = ProfilSetting::firstOrNew(['key' => $key]);
        $setting->judul = $request->judul;

        if ($key === 'visi_misi' && ($request->filled('visi') || $request->filled('misi'))) {
            $setting->konten = json_encode([
                'visi' => $request->visi,
                'misi' => $request->misi,
            ], JSON_UNESCAPED_UNICODE);
        } else {
            $rawKonten = (string) $request->konten;
            if (trim(strip_tags($rawKonten)) === '') {
                $setting->konten = null;
            } else {
                $setting->konten = function_exists('clean') ? clean($rawKonten) : $rawKonten;
            }
        }

        if ($request->hasFile('gambar')) {
            if ($setting->gambar && Storage::disk('public')->exists($setting->gambar)) {
                Storage::disk('public')->delete($setting->gambar);
            }
            $setting->gambar = $request->file('gambar')->store('profil_cms', 'public');
        }

        $setting->save();

        AuditLog::record(
            'UPDATE_CMS',
            'profil',
            "Memperbarui konten halaman profil: {$setting->judul} ({$key})",
            (string) $setting->id
        );

        return back()->with('success', "Konten [{$setting->judul}] berhasil diperbarui.");
    }

    // Mengembalikan gambar ke bawaan sistem
    public function hapusGambar($key)
    {
        if (!in_array($key, self::ALLOWED_KEYS, true)) {
            abort(404, 'Bagian profil tidak ditemukan.');
        }

        $setting = ProfilSetting::where('key', $key)->first();
        if ($setting && $setting->gambar) {
            if (Storage::disk('public')->exists($setting->gambar)) {
                Storage::disk('public')->delete($setting->gambar);
            }
            $setting->gambar = null;
            $setting->save();

            AuditLog::record(
                'UPDATE_CMS',
                'profil',
                "Mengembalikan gambar halaman profil ke gambar bawaan ({$key})",
                (string) $setting->id
            );
        }

        return back()->with('success', "Gambar telah berhasil dikembalikan ke bawaan sistem.");
    }
}
