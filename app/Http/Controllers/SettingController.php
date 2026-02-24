<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Show settings page
     */
    public function index()
    {
        $settings = Setting::getAllSettings();
        return view('settings.index', compact('settings'));
    }

    /**
     * Update all settings at once
     */
    public function updateAll(Request $request)
    {
        // Validation
        $request->validate([
            // Company
            'app_name' => 'required|string|max:100',
            'company_name' => 'required|string|max:150',
            'site_name' => 'required|string|max:100',
            'company_address' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:50',
            'company_email' => 'nullable|email|max:100',
            
            // Files (Optional updates)
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png,jpg,jpeg,gif|max:1024',
            
            // Theme
            'theme_preset' => 'nullable|string|max:20',
            
            // Notifications
            'service_alert_days' => 'nullable|integer|min:1|max:30',
            'notification_email' => 'nullable|email|max:100',

            // Signature
            'ttd_city' => 'nullable|string|max:100',
            'ttd_jabatan' => 'nullable|string|max:100',
            'ttd_nama' => 'nullable|string|max:100',
            'ttd_nip' => 'nullable|string|max:50',
            'ttd_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // 1. Update Company Info
        Setting::set('app_name', $request->app_name, 'text', 'company');
        Setting::set('company_name', $request->company_name, 'text', 'company');
        Setting::set('site_name', $request->site_name, 'text', 'company');
        Setting::set('company_address', $request->company_address, 'text', 'company');
        Setting::set('company_phone', $request->company_phone, 'text', 'company');
        Setting::set('company_email', $request->company_email, 'text', 'company');

        // 2. Handle Logo Upload
        if ($request->hasFile('logo')) {
            $oldLogo = Setting::get('logo_path');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('logo')->store('logos', 'public');
            Setting::set('logo_path', $path, 'file', 'company');
        }

        // 3. Handle Favicon Upload
        if ($request->hasFile('favicon')) {
            $oldFavicon = Setting::get('favicon_path');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }
            $path = $request->file('favicon')->store('favicons', 'public');
            Setting::set('favicon_path', $path, 'file', 'company');
        }

        // 4. Update Theme
        if($request->theme_preset) {
            Setting::set('theme_preset', $request->theme_preset, 'text', 'theme');
        }

        // ... existing updates ...
        
        // 5. Update Notifications
        Setting::set('low_stock_alert', $request->has('low_stock_alert') ? '1' : '0', 'boolean', 'notification');
        Setting::set('service_alert', $request->has('service_alert') ? '1' : '0', 'boolean', 'notification');
        if($request->service_alert_days) Setting::set('service_alert_days', $request->service_alert_days, 'number', 'notification');
        Setting::set('notification_email', $request->notification_email, 'text', 'notification');

        // 6. Update Signature (TTD) Settings
        if($request->has('ttd_city')) Setting::set('ttd_city', $request->ttd_city, 'text', 'signature');
        if($request->has('ttd_jabatan')) Setting::set('ttd_jabatan', $request->ttd_jabatan, 'text', 'signature');
        if($request->has('ttd_nama')) Setting::set('ttd_nama', $request->ttd_nama, 'text', 'signature');
        if($request->has('ttd_nip')) Setting::set('ttd_nip', $request->ttd_nip, 'text', 'signature');

        // Handle TTD Image Upload
        if ($request->hasFile('ttd_image')) {
            $oldTtd = Setting::get('ttd_image');
            if ($oldTtd && Storage::disk('public')->exists($oldTtd)) {
                Storage::disk('public')->delete($oldTtd);
            }
            $path = $request->file('ttd_image')->store('ttd', 'public');
            Setting::set('ttd_image', $path, 'file', 'signature');
        }

        return back()->with('success', 'Semua pengaturan berhasil disimpan.');
    }
}
