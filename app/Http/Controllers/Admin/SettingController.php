<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        // Normalize arrays stored as JSON or CSV to arrays for the view
        if (!empty($settings['about_features'])) {
            $settings['about_features'] = json_decode($settings['about_features'], true);
            if (!is_array($settings['about_features'])) {
                $settings['about_features'] = explode('|', $settings['about_features']);
            }
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            // General
            'site_name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:1024',
            'header_text' => 'nullable|string',
            'footer_text' => 'nullable|string',

            // Hero
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string',
            'hero_cta_text' => 'nullable|string|max:255',
            'hero_cta_link' => 'nullable|string|max:255',
            'hero_date' => 'nullable|date', // countdown date

            // About
            'about_intro' => 'nullable|string',
            'about_highlight' => 'nullable|string',
            'about_features.*' => 'nullable|string|max:255',
            'about_recognition' => 'nullable|string',
            'about_community' => 'nullable|string',

            // Footer / contact / socials
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',

            // SEO
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',

            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,avif|max:4096',
        ]);

        // Fields to save directly (string values)
        $directFields = [
            'site_name','header_text','footer_text','contact_email','contact_phone',
            'facebook','twitter','instagram','meta_title','meta_description',
            'hero_title','hero_subtitle','hero_cta_text','hero_cta_link',
            'about_intro','about_highlight','about_recognition','about_community',
            'hero_date'
        ];

        foreach ($directFields as $key) {
            if ($request->has($key)) {
                $value = $request->input($key);
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            } else {
                // For hero_date and others we still want to allow clearing; if field not present we skip
            }
        }

        // Handle about features (array)
        $aboutFeatures = $request->input('about_features', []);
        // sanitize and remove empty
        $aboutFeatures = array_filter(array_map('trim', (array)$aboutFeatures));
        if (!empty($aboutFeatures)) {
            Setting::updateOrCreate(['key' => 'about_features'], ['value' => json_encode(array_values($aboutFeatures))]);
        } else {
            // If user cleared all features, remove setting or set empty
            Setting::updateOrCreate(['key' => 'about_features'], ['value' => json_encode([])]);
        }
        
        // Handle visibility toggles (checkboxes) - default to 0 when not present
        $sectionKeys = [
            'section_hero_active',
            'section_about_active',
            'section_events_active',
            'section_leaderboard_active',
            'section_gallery_active',
            'section_videos_active',
            'section_faq_active',
            'section_contact_active',
        ];

        foreach ($sectionKeys as $skey) {
            $val = $request->has($skey) ? '1' : '0';
            Setting::updateOrCreate(['key' => $skey], ['value' => $val]);
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // delete old logo if exists
            $old = Setting::where('key', 'logo')->first();
            if ($old && $old->value && Storage::disk('public')->exists($old->value)) {
                Storage::disk('public')->delete($old->value);
            }

            $path = $request->file('logo')->store('settings','public');
            Setting::updateOrCreate(['key'=>'logo'], ['value'=>$path]);
        }

        // Handle hero image upload
        if ($request->hasFile('hero_image')) {
            $old = Setting::where('key', 'hero_image')->first();
            if ($old && $old->value && Storage::disk('public')->exists($old->value)) {
                Storage::disk('public')->delete($old->value);
            }

            $path = $request->file('hero_image')->store('settings','public');
            Setting::updateOrCreate(['key'=>'hero_image'], ['value'=>$path]);
        }


        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $old = Setting::where('key', 'favicon')->first();
            if ($old && $old->value && Storage::disk('public')->exists($old->value)) {
                Storage::disk('public')->delete($old->value);
            }

            $path = $request->file('favicon')->store('settings','public');
            Setting::updateOrCreate(['key'=>'favicon'], ['value'=>$path]);
        }

        return redirect()->back()->with('success','Settings updated successfully!');
    }
}
