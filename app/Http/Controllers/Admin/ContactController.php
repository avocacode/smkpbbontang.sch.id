<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SchoolContact;

class ContactController extends Controller
{
    public function edit()
    {
        $contact = SchoolContact::firstOrNew();
        return view('admin.contact.edit', compact('contact'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'instagram_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'facebook_url' => 'nullable|url',
            'maps_embed_url' => 'nullable|string',
        ]);

        $contact = SchoolContact::firstOrNew();
        $contact->fill($request->all());
        $contact->save();

        return redirect()->back()->with('success', 'Informasi kontak berhasil diperbarui.');
    }
}
