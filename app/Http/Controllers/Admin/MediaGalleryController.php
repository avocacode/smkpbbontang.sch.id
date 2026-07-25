<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MediaGallery;
use Illuminate\Support\Facades\Storage;

class MediaGalleryController extends Controller
{
    public function index()
    {
        $galleries = MediaGallery::latest('event_date')->paginate(12);
        return view('admin.media-gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.media-gallery.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:image,video',
            'video_url' => 'required_if:type,video|nullable|url',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:kegiatan,prestasi,fasilitas,lainnya',
            'event_date' => 'nullable|date',
            'image' => 'required_if:type,image|image|max:2048',
        ]);

        $data = $request->only(['type', 'video_url', 'title', 'description', 'category', 'event_date']);
        
        if (!$data['event_date']) {
            $data['event_date'] = now();
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_gallery.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/gallery'), $filename);
            $data['image_url'] = 'uploads/gallery/' . $filename;
        } elseif ($data['type'] === 'video' && $data['video_url']) {
            // Auto thumbnail from youtube
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $data['video_url'], $match);
            if (isset($match[1])) {
                $data['image_url'] = 'https://img.youtube.com/vi/' . $match[1] . '/hqdefault.jpg';
            }
        }

        MediaGallery::create($data);

        return redirect()->route('admin.media-galleries.index')->with('success', 'Media berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $gallery = MediaGallery::findOrFail($id);
        return view('admin.media-gallery.form', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        $gallery = MediaGallery::findOrFail($id);

        $request->validate([
            'type' => 'required|in:image,video',
            'video_url' => 'required_if:type,video|nullable|url',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:kegiatan,prestasi,fasilitas,lainnya',
            'event_date' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['type', 'video_url', 'title', 'description', 'category', 'event_date']);

        if ($request->hasFile('image')) {
            if ($gallery->image_url && file_exists(public_path($gallery->image_url))) {
                unlink(public_path($gallery->image_url));
            }
            $file = $request->file('image');
            $filename = time() . '_gallery.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/gallery'), $filename);
            $data['image_url'] = 'uploads/gallery/' . $filename;
        } elseif ($data['type'] === 'video' && $data['video_url']) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $data['video_url'], $match);
            if (isset($match[1])) {
                $data['image_url'] = 'https://img.youtube.com/vi/' . $match[1] . '/hqdefault.jpg';
            }
        }

        $gallery->update($data);

        return redirect()->route('admin.media-galleries.index')->with('success', 'Media berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $gallery = MediaGallery::findOrFail($id);
        // Only delete file if it's a local file (not youtube url)
        if ($gallery->image_url && !str_starts_with($gallery->image_url, 'http') && file_exists(public_path($gallery->image_url))) {
            unlink(public_path($gallery->image_url));
        }
        $gallery->delete();

        return redirect()->route('admin.media-galleries.index')->with('success', 'Media berhasil dihapus.');
    }
}
