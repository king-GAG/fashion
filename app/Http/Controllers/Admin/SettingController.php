<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        // Redirect to catalog settings by default
        return redirect()->route('admin.settings.catalog');
    }
    
    public function catalog()
    {
        $settings = [
            'header_text' => Setting::get('header_text'),
            'store_icon' => Setting::get('store_icon'),
            'footer_text' => Setting::get('footer_text'),
            'theme_color' => Setting::get('theme_color', '#2C3E50'),
            'primary_font' => Setting::get('primary_font', 'Inter'),
            'heading_font' => Setting::get('heading_font', 'Inter'),
            'contact_phone' => Setting::get('contact_phone', ''),
            'contact_email' => Setting::get('contact_email', ''),
            'contact_address' => Setting::get('contact_address', ''),
        ];
        
        return view('admin.settings.catalog', compact('settings'));
    }
    
    public function admin()
    {
        $settings = [
            'website_title' => Setting::get('website_title', 'Fashion E-Catalog'),
            'hero_text' => Setting::get('hero_text', 'Welcome to Fashion E-Catalog'),
            'hero_tagline' => Setting::get('hero_tagline'),
            'hero_subtitle' => Setting::get('hero_subtitle'),
            'admin_theme_color' => Setting::get('admin_theme_color', '#8B4513'),
        ];
        
        return view('admin.settings.admin', compact('settings'));
    }


    
    public function updateHeader(Request $request)
    {
        $request->validate([
            'header_text' => 'required|string|max:255',
        ]);

        Setting::set('header_text', $request->header_text);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Header text updated successfully!');
    }
    
    public function updateStoreIcon(Request $request)
    {
        $request->validate([
            'store_icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        // Delete old store icon if exists
        $oldIcon = Setting::get('store_icon');
        if ($oldIcon && Storage::disk('public')->exists($oldIcon)) {
            Storage::disk('public')->delete($oldIcon);
        }

        // Store new store icon
        $iconPath = $request->file('store_icon')->store('icons', 'public');
        
        // Save to settings
        Setting::set('store_icon', $iconPath);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Store icon updated successfully!');
    }
    
    public function updateFooter(Request $request)
    {
        $request->validate([
            'footer_text' => 'nullable|string',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'contact_address' => 'nullable|string|max:500',
        ]);

        Setting::set('footer_text', $request->footer_text);
        Setting::set('contact_phone', $request->contact_phone);
        Setting::set('contact_email', $request->contact_email);
        Setting::set('contact_address', $request->contact_address);

        return redirect()->route('admin.settings.catalog')
            ->with('success', 'Footer and contact information updated successfully!');
    }
    
    public function updateThemeColors(Request $request)
    {
        $request->validate([
            'theme_color' => 'required|string',
        ]);

        Setting::set('theme_color', $request->theme_color);

        return redirect()->route('admin.settings.catalog')
            ->with('success', 'Theme color updated successfully!');
    }

    public function updateAdminSettings(Request $request)
    {
        $request->validate([
            'website_title' => 'required|string|max:255',
            'hero_text' => 'required|string|max:500',
            'hero_tagline' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'admin_theme_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/'
        ]);

        Setting::set('website_title', $request->website_title);
        Setting::set('hero_text', $request->hero_text);
        Setting::set('hero_tagline', $request->hero_tagline);
        Setting::set('hero_subtitle', $request->hero_subtitle);
        Setting::set('admin_theme_color', $request->admin_theme_color);

        return redirect()->back()->with('success', 'Admin settings updated successfully!');
    }

    public function updateCatalog(Request $request)
    {
        $request->validate([
            'header_text' => 'required|string|max:255',
            'footer_text' => 'nullable|string',
            'theme_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'accent_color' => 'required|string|max:7',
            'primary_font' => 'required|string|max:100',
            'heading_font' => 'required|string|max:100',
            'store_icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('store_icon')) {
            // Delete old icon if exists
            $oldIcon = Setting::get('store_icon');
            if ($oldIcon && file_exists(public_path($oldIcon))) {
                unlink(public_path($oldIcon));
            }
            
            $file = $request->file('store_icon');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/icons'), $filename);
            Setting::set('store_icon', 'uploads/icons/' . $filename);
        }

        // Update other settings
        Setting::set('header_text', $request->header_text);
        Setting::set('footer_text', $request->footer_text);
        Setting::set('theme_color', $request->theme_color);
        Setting::set('secondary_color', $request->secondary_color);
        Setting::set('accent_color', $request->accent_color);
        Setting::set('primary_font', $request->primary_font);
        Setting::set('heading_font', $request->heading_font);

        return redirect()->route('admin.settings.catalog')->with('success', 'Catalog settings updated successfully!');
    }
    
    public function updateAdmin(Request $request)
    {
        $request->validate([
            'website_title' => 'required|string|max:255',
            'hero_text' => 'required|string|max:255',
            'hero_tagline' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string',
            'admin_theme_color' => 'required|string|max:7',
        ]);

        Setting::set('website_title', $request->website_title);
        Setting::set('hero_text', $request->hero_text);
        Setting::set('hero_tagline', $request->hero_tagline);
        Setting::set('hero_subtitle', $request->hero_subtitle);
        Setting::set('admin_theme_color', $request->admin_theme_color);

        return redirect()->route('admin.settings.admin')->with('success', 'Admin settings updated successfully!');
    }
    
    public function deleteIcon()
    {
        $oldIcon = Setting::get('store_icon');
        if ($oldIcon && file_exists(public_path($oldIcon))) {
            unlink(public_path($oldIcon));
        }
        
        Setting::set('store_icon', null);
        
        return redirect()->back()->with('success', 'Store icon deleted successfully!');
    }

    public function updateAdminPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $admin = auth('admin')->user();
        
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $admin->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Password updated successfully!');
    }
}