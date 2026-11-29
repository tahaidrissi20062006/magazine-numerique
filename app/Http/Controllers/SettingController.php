<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function edit()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Accès refusé : action réservée aux administrateurs.');
        }

        return view('admin.settings');
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Accès refusé : action réservée aux administrateurs.');
        }

        $validated = $request->validate([
            'site_name'     => 'required|string|max:100',
            'site_tagline'  => 'nullable|string|max:150',
            'site_subtitle' => 'nullable|string|max:255',
            'footer_text'   => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:150',
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo'          => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:1536',
            'favicon'       => 'nullable|file|mimes:ico,png,jpg,webp,svg|max:1024',
        ]);

        foreach (['site_name', 'site_tagline', 'site_subtitle', 'footer_text', 'contact_email', 'primary_color'] as $key) {
            Setting::set($key, $validated[$key] ?? '');
        }

        // Suppression du logo si demandée
        if ($request->boolean('remove_logo')) {
            $this->deleteOldBrandingFile(setting('logo_path'));
            Setting::set('logo_path', null);
        }

        // Suppression du favicon si demandée
        if ($request->boolean('remove_favicon')) {
            $this->deleteOldBrandingFile(setting('favicon_path'));
            Setting::set('favicon_path', null);
        }

        // Upload d'un nouveau logo
        if ($request->hasFile('logo')) {
            $this->deleteOldBrandingFile(setting('logo_path'));
            $storedLogo = $this->storeBrandingFile($request->file('logo'), 'logo');
            Setting::set('logo_path', $storedLogo);
        }

        // Upload du favicon
        if ($request->hasFile('favicon')) {
            $this->deleteOldBrandingFile(setting('favicon_path'));
            $storedFavicon = $this->storeBrandingFile($request->file('favicon'), 'favicon');
            Setting::set('favicon_path', $storedFavicon);
        }

        return back()->with('success', 'Les paramètres du site ont été mis à jour avec succès !');
    }

    private function storeBrandingFile(UploadedFile $file, string $prefix): string
    {
        $brandingDir = public_path('images/branding');

        if ((is_dir($brandingDir) && is_writable($brandingDir)) || (!is_dir($brandingDir) && is_writable(public_path()))) {
            if (!File::exists($brandingDir)) {
                File::makeDirectory($brandingDir, 0755, true);
            }

            $fileName = $prefix . '-' . Str::uuid() . '.' . $file->extension();
            $file->move($brandingDir, $fileName);

            return 'images/branding/' . $fileName;
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $mime = $ext === 'svg'
            ? 'image/svg+xml'
            : ($file->getMimeType() ?: 'image/png');

        $base64 = base64_encode(file_get_contents($file->getRealPath()));

        return "data:{$mime};base64,{$base64}";
    }

    private function deleteOldBrandingFile(?string $path): void
    {
        if (!$path || str_starts_with($path, 'data:')) {
            return;
        }

        $fullPath = public_path($path);
        if (is_writable(dirname($fullPath)) && File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}