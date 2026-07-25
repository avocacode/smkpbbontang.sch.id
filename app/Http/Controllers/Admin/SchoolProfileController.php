<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SchoolProfile;
use App\Models\SchoolLeader;
use Illuminate\Support\Facades\Storage;

class SchoolProfileController extends Controller
{
    public function edit()
    {
        $profile = SchoolProfile::first();
        $leaders = SchoolLeader::all();
        return view('admin.school-profile.edit', compact('profile', 'leaders'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'history' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $profile = SchoolProfile::firstOrNew();
        $data = $request->only(['title', 'history', 'vision', 'mission']);

        if ($request->hasFile('image')) {
            if ($profile->image_url && file_exists(public_path($profile->image_url))) {
                unlink(public_path($profile->image_url));
            }
            $file = $request->file('image');
            $filename = time() . '_school_profile.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/school-profile'), $filename);
            $data['image_url'] = 'uploads/school-profile/' . $filename;
        }

        $profile->fill($data);
        $profile->save();

        return redirect()->back()->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
