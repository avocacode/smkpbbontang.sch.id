<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\Carousel;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::orderBy('order')->get();
        return view('admin.carousels.index', compact('carousels'));
    }

    public function create()
    {
        return view('admin.carousels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_carousel.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/carousels'), $filename);
            $data['image_url'] = 'uploads/carousels/' . $filename;
        }

        Carousel::create($data);

        return redirect()->route('admin.carousels.index')->with('success', 'Carousel added successfully.');
    }

    public function edit(Carousel $carousel)
    {
        return view('admin.carousels.edit', compact('carousel'));
    }

    public function update(Request $request, Carousel $carousel)
    {
        $request->validate([
            'image' => 'nullable|image|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable',
        ]);

        $data = $request->except('image');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($carousel->image_url && file_exists(public_path($carousel->image_url))) {
                unlink(public_path($carousel->image_url));
            }
            $file = $request->file('image');
            $filename = time() . '_carousel.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/carousels'), $filename);
            $data['image_url'] = 'uploads/carousels/' . $filename;
        }

        $carousel->update($data);

        return redirect()->route('admin.carousels.index')->with('success', 'Carousel updated successfully.');
    }

    public function destroy(Carousel $carousel)
    {
        if ($carousel->image_url && file_exists(public_path($carousel->image_url))) {
            unlink(public_path($carousel->image_url));
        }
        $carousel->delete();
        return redirect()->route('admin.carousels.index')->with('success', 'Carousel deleted successfully.');
    }
}
