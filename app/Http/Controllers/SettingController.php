<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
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
            'logo'          => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'favicon'       => 'nullable|mimes:ico,png,jpg,webp,svg|max:1024',
        ]);

        foreach (['site_name', 'site_tagline', 'site_subtitle', 'footer_text', 'contact_email', 'primary_color'] as $key) {
            Setting::set($key, $validated[$key] ?? '');
        }

        $brandingDir = public_path('images/branding');
        if (!File::exists($brandingDir)) {
            File::makeDirectory($brandingDir, 0755, true);
        }

        // Suppression du logo si demandée
        if ($request->boolean('remove_logo')) {
            $oldLogo = setting('logo_path');
            if ($oldLogo && File::exists(public_path($oldLogo))) {
                File::delete(public_path($oldLogo));
            }
            Setting::set('logo_path', null);
        }

        // Upload d'un nouveau logo
        if ($request->hasFile('logo')) {
            $oldLogo = setting('logo_path');
            if ($oldLogo && File::exists(public_path($oldLogo))) {
                File::delete(public_path($oldLogo));
            }

            $logoName = 'logo-' . Str::uuid() . '.' . $request->file('logo')->extension();
            $request->file('logo')->move($brandingDir, $logoName);
            Setting::set('logo_path', 'images/branding/' . $logoName);
        }

        // Upload du favicon
        if ($request->hasFile('favicon')) {
            $oldFavicon = setting('favicon_path');
            if ($oldFavicon && File::exists(public_path($oldFavicon))) {
                File::delete(public_path($oldFavicon));
            }

            $favName = 'favicon-' . Str::uuid() . '.' . $request->file('favicon')->extension();
            $request->file('favicon')->move($brandingDir, $favName);
            Setting::set('favicon_path', 'images/branding/' . $favName);
        }

        return back()->with('success', 'Les paramètres du site ont été mis à jour avec succès !');
    }
}