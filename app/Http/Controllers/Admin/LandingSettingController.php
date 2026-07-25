<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\LandingSetting;
use Illuminate\Support\Facades\Storage;

class LandingSettingController extends Controller
{
    public function edit()
    {
        $setting = LandingSetting::firstOrNew();
        $featuredPrograms = \App\Models\FeaturedProgram::all();
        $portals = \App\Models\Portal::orderBy('sort_order')->get();
        return view('admin.landing-setting.edit', compact('setting', 'featuredPrograms', 'portals'));
    }

    public function update(Request $request)
    {
        $request->validate([
            // General
            'school_name' => 'nullable|string|max:255',
            'school_logo' => 'nullable|image|max:2048',
            'page_title' => 'nullable|string|max:255',
            'accreditation_text' => 'nullable|string|max:255',

            // Hero
            'hero_title' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_image' => 'nullable|image|max:2048', // For upload
            'hero_image_url' => 'nullable|string', // Fallback/current
            
            // Welcome
            'welcome_title' => 'nullable|string|max:255',
            'welcome_message' => 'nullable|string',
            'headmaster_name' => 'nullable|string|max:255',
            'headmaster_image' => 'nullable|image|max:2048',
            'headmaster_image_url' => 'nullable|string',

            // CTA
            'cta_title' => 'nullable|string|max:255',
            'cta_description' => 'nullable|string',
            'cta_url' => 'nullable|string',
            'cta_text' => 'nullable|string|max:255',

            // Login Page
            'login_title' => 'nullable|string|max:255',
            'login_description' => 'nullable|string',
            'login_hero_image' => 'nullable|image|max:2048',
            'login_hero_image_url' => 'nullable|string',
            'login_hero_title' => 'nullable|string|max:255',
            'login_hero_description' => 'nullable|string',

            // Quick Stats
            'stats_1_value' => 'nullable|string|max:255',
            'stats_1_label' => 'nullable|string|max:255',
            'stats_2_value' => 'nullable|string|max:255',
            'stats_2_label' => 'nullable|string|max:255',
            'stats_3_value' => 'nullable|string|max:255',
            'stats_3_label' => 'nullable|string|max:255',
            'stats_4_value' => 'nullable|string|max:255',
            'stats_4_label' => 'nullable|string|max:255',
        ]);

        $setting = LandingSetting::firstOrNew();
        $data = $request->except(['hero_image', 'headmaster_image', 'login_hero_image', 'school_logo']);

        // Handle File Uploads
        if ($request->hasFile('hero_image')) {
            if ($setting->hero_image_url && file_exists(public_path($setting->hero_image_url))) {
                unlink(public_path($setting->hero_image_url));
            }
            $file = $request->file('hero_image');
            $filename = time() . '_hero.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/landing'), $filename);
            $data['hero_image_url'] = 'uploads/landing/' . $filename;
        }

        if ($request->hasFile('headmaster_image')) {
            if ($setting->headmaster_image_url && file_exists(public_path($setting->headmaster_image_url))) {
                unlink(public_path($setting->headmaster_image_url));
            }
            $file = $request->file('headmaster_image');
            $filename = time() . '_headmaster.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/landing'), $filename);
            $data['headmaster_image_url'] = 'uploads/landing/' . $filename;
        }

        if ($request->hasFile('school_logo')) {
            if ($setting->school_logo && file_exists(public_path($setting->school_logo))) {
                unlink(public_path($setting->school_logo));
            }
            $file = $request->file('school_logo');
            $filename = time() . '_logo.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/landing'), $filename);
            $data['school_logo'] = 'uploads/landing/' . $filename;
        }

        if ($request->hasFile('login_hero_image')) {
             if ($setting->login_hero_image_url && file_exists(public_path($setting->login_hero_image_url))) {
                unlink(public_path($setting->login_hero_image_url));
            }
            $file = $request->file('login_hero_image');
            $filename = time() . '_login_hero.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/landing'), $filename);
            $data['login_hero_image_url'] = 'uploads/landing/' . $filename;
        }

        $setting->fill($data);
        $setting->save();

        return redirect()->back()->with('success', 'Pengaturan Landing Page berhasil diperbarui.');
    }
}
