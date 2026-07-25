<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portal;
use Illuminate\Support\Facades\File;

class PortalController extends Controller
{
    public function create()
    {
        return view('admin.portal.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'url' => 'required|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_portal.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/portals'), $filename);
            $data['image'] = 'uploads/portals/' . $filename;
        }

        Portal::create($data);

        return redirect()->route('admin.landing-settings.edit')->with('success', 'Portal berhasil ditambahkan.')->with('active_tab', 'portals');
    }

    public function edit(Portal $portal)
    {
        return view('admin.portal.form', compact('portal'));
    }

    public function update(Request $request, Portal $portal)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'url' => 'required|string|max:255',
            'sort_order' => 'required|integer',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            // Delete old image
            if ($portal->image && File::exists(public_path($portal->image))) {
                File::delete(public_path($portal->image));
            }

            $file = $request->file('image');
            $filename = time() . '_portal.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/portals'), $filename);
            $data['image'] = 'uploads/portals/' . $filename;
        }

        $portal->update($data);

        return redirect()->route('admin.landing-settings.edit')->with('success', 'Portal berhasil diperbarui.')->with('active_tab', 'portals');
    }

    public function destroy(Portal $portal)
    {
        if ($portal->image && File::exists(public_path($portal->image))) {
            File::delete(public_path($portal->image));
        }
        
        $portal->delete();
        
        return redirect()->route('admin.landing-settings.edit')->with('success', 'Portal berhasil dihapus.')->with('active_tab', 'portals');
    }
}
