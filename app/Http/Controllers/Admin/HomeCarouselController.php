<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeCarouselImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeCarouselController extends Controller
{
    public function index(): View
    {
        $carousels = HomeCarouselImage::latest()->get();

        return view('Admin.web-controll.home-carousel', compact('carousels'));
    }

    public function create(): View
    {
        return view('Admin.web-controll.home-carousel-create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $imagePath = $request->file('image')->store('home-carousel', 'public');

        HomeCarouselImage::create([
            'image_path' => $imagePath,
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('admin.web-controll.home-carousel.index')->with('success', 'Carousel item created.');
    }

    public function edit(HomeCarouselImage $carousel): View
    {
        return view('Admin.web-controll.home-carousel-edit', [
            'carousel' => $carousel,
        ]);
    }

    public function update(Request $request, HomeCarouselImage $carousel): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($carousel->image_path);
            $carousel->image_path = $request->file('image')->store('home-carousel', 'public');
        }

        $carousel->title = $data['title'] ?? null;
        $carousel->description = $data['description'] ?? null;
        $carousel->save();

        return redirect()->route('admin.web-controll.home-carousel.index')->with('success', 'Carousel item updated.');
    }

    public function destroy(HomeCarouselImage $carousel): RedirectResponse
    {
        Storage::disk('public')->delete($carousel->image_path);
        $carousel->delete();

        return redirect()->route('admin.web-controll.home-carousel.index')->with('success', 'Carousel item deleted.');
    }
}
