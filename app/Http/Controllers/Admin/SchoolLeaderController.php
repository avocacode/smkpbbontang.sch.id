<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\SchoolLeader;
use Illuminate\Support\Facades\Storage;

class SchoolLeaderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'role']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_leader.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/school-leaders'), $filename);
            $data['image_url'] = 'uploads/school-leaders/' . $filename;
        }

        SchoolLeader::create($data);

        return redirect()->back()->with('success', 'Pimpinan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $leader = SchoolLeader::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'role']);

        if ($request->hasFile('image')) {
            if ($leader->image_url && file_exists(public_path($leader->image_url))) {
                unlink(public_path($leader->image_url));
            }
            $file = $request->file('image');
            $filename = time() . '_leader.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/school-leaders'), $filename);
            $data['image_url'] = 'uploads/school-leaders/' . $filename;
        }

        $leader->update($data);

        return redirect()->back()->with('success', 'Data pimpinan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $leader = SchoolLeader::findOrFail($id);
        if ($leader->image_url && file_exists(public_path($leader->image_url))) {
            unlink(public_path($leader->image_url));
        }
        $leader->delete();

        return redirect()->back()->with('success', 'Pimpinan berhasil dihapus.');
    }
}
