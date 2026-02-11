<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSermonRequest;
use App\Models\sermon_tbl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SermonTblController extends Controller
{
    /**
     * Display a listing of the sermons.
     */
    public function index()
    {
        $sermons = sermon_tbl::latest()->paginate(10);
        return view('Admin.sermon.index', compact('sermons'));
    }

    /**
     * Show the form for creating a new sermon.
     */
    public function create()
    {
        return view('Admin.sermon.create');
    }

    /**
     * Store a newly created sermon in storage.
     */
    public function store(StoreSermonRequest $request)
    {
        $validated = $request->validated();

        // Handle image upload
        if ($request->hasFile('image_cover')) {
            $path = $request->file('image_cover')->store('sermons', 'public');
            $validated['image_cover'] = 'storage/' . $path;
        }

        sermon_tbl::create($validated);

        return redirect()->route('sermons.index')
            ->with('success', 'Sermon created successfully!');
    }

    /**
     * Display the specified sermon.
     */
    public function show(sermon_tbl $sermon)
    {
        return view('Admin.sermon.show', compact('sermon'));
    }

    /**
     * Show the form for editing the specified sermon.
     */
    public function edit(sermon_tbl $sermon)
    {
        return view('Admin.sermon.edit', compact('sermon'));
    }

    /**
     * Update the specified sermon in storage.
     */
    public function update(StoreSermonRequest $request, sermon_tbl $sermon)
    {
        $validated = $request->validated();

        // Handle image upload
        if ($request->hasFile('image_cover')) {
            // Delete old image if exists
            if ($sermon->image_cover) {
                $this->deleteImage($sermon->image_cover);
            }

            $path = $request->file('image_cover')->store('sermons', 'public');
            $validated['image_cover'] = 'storage/' . $path;
        }

        $sermon->update($validated);

        return redirect()->route('sermons.index')
            ->with('success', 'Sermon updated successfully!');
    }

    /**
     * Remove the specified sermon from storage.
     */
    public function destroy(sermon_tbl $sermon)
    {
        // Delete image file if exists
        if ($sermon->image_cover) {
            $this->deleteImage($sermon->image_cover);
        }

        $sermon->delete();

        return redirect()->route('sermons.index')
            ->with('success', 'Sermon deleted successfully!');
    }

    protected function deleteImage(string $publicPath): void
    {
        $relativePath = str_replace('storage/', '', $publicPath);
        Storage::disk('public')->delete($relativePath);
    }
}
