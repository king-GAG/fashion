<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'website_title' => Setting::getValue('website_title', 'Fashion Catalog'),
            'hero_text' => Setting::getValue('hero_text', 'Selamat Datang di Fashion Catalog'),
            'hero_tagline' => Setting::getValue('hero_tagline', 'Temukan Gaya Anda'),
            'hero_subtitle' => Setting::getValue('hero_subtitle', '"Dimana Setiap Benang Menceritakan Kisah, dan Setiap Kisah Memiliki Arti"'),
            'admin_theme_color' => Setting::getValue('admin_theme_color', '#2c3e50'),
            'header_text' => Setting::getValue('header_text', 'Fashion Catalog'),
            'footer_text' => Setting::getValue('footer_text', 'Fashion Catalog - Temukan gaya terbaikmu'),
            'theme_color' => Setting::getValue('theme_color', '#2c3e50'),
            'secondary_color' => Setting::getValue('secondary_color', '#34495e'),
            'accent_color' => Setting::getValue('accent_color', '#e74c3c'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateAdminSettings(Request $request)
    {
        $request->validate([
            'website_title' => 'required|string|max:255',
            'hero_text' => 'required|string|max:500',
            'hero_tagline' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'admin_theme_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        Setting::setValue('website_title', $request->website_title);
        Setting::setValue('hero_text', $request->hero_text);
        Setting::setValue('hero_tagline', $request->hero_tagline);
        Setting::setValue('hero_subtitle', $request->hero_subtitle);
        Setting::setValue('admin_theme_color', $request->admin_theme_color);

        return redirect()->route('admin.settings')
            ->with('success', 'Website settings updated successfully!');
    }



    public function updateHeader(Request $request)
    {
        $request->validate([
            'header_text' => 'nullable|string|max:255',
        ]);

        Setting::setValue('header_text', $request->header_text);

        return redirect()->route('admin.settings')
            ->with('success', 'Header text updated successfully!');
    }

    public function updateFooter(Request $request)
    {
        $request->validate([
            'footer_text' => 'nullable|string|max:500',
        ]);

        Setting::setValue('footer_text', $request->footer_text);

        return redirect()->route('admin.settings')
            ->with('success', 'Footer information updated successfully!');
    }

    public function updateThemeColors(Request $request)
    {
        $request->validate([
            'theme_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'accent_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        Setting::setValue('theme_color', $request->theme_color);
        Setting::setValue('secondary_color', $request->secondary_color);
        Setting::setValue('accent_color', $request->accent_color);

        return redirect()->route('admin.settings')
            ->with('success', 'Theme colors updated successfully!');
    }
}