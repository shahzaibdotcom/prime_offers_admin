<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSection;
use App\Models\HomeTile;
use Illuminate\Http\Request;

use App\Traits\UploadsImages;

class HomeSectionController extends Controller
{
    use UploadsImages;
    public function index()
    {
        $sections = HomeSection::withCount('tiles')->orderBy('order')->get();
        return view('admin.home_sections.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.home_sections.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:carousel,grid,list,banner',
            'order' => 'required|integer',
            'is_active' => 'boolean'
        ]);

        $data['is_active'] = $request->has('is_active');

        HomeSection::create($data);

        return redirect()->route('admin.home-sections.index')->with('success', 'Home section created successfully.');
    }

    public function show(HomeSection $homeSection)
    {
        $homeSection->load('tiles');
        return view('admin.home_sections.show', compact('homeSection'));
    }

    public function edit(HomeSection $homeSection)
    {
        return view('admin.home_sections.edit', compact('homeSection'));
    }

    public function update(Request $request, HomeSection $homeSection)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:carousel,grid,list,banner',
            'order' => 'required|integer',
            'is_active' => 'boolean'
        ]);

        $data['is_active'] = $request->has('is_active');

        $homeSection->update($data);

        return redirect()->route('admin.home-sections.index')->with('success', 'Home section updated successfully.');
    }

    public function destroy(HomeSection $homeSection)
    {
        $homeSection->delete();
        return redirect()->route('admin.home-sections.index')->with('success', 'Home section deleted successfully.');
    }

    // Tile management
    public function addTile(Request $request, HomeSection $homeSection)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|max:2048',
            'action_type' => 'nullable|string',
            'action_value' => 'nullable|string',
            'order' => 'required|integer'
        ]);

        if ($request->hasFile('image_file')) {
            $data['image_url'] = $this->uploadImage($request->file('image_file'), 'home');
        }

        if (empty($data['image_url'])) {
            return back()->withErrors(['image_url' => 'Please provide an image URL or upload a file.']);
        }

        $homeSection->tiles()->create($data);

        return back()->with('success', 'Tile added successfully.');
    }

    public function deleteTile(HomeTile $tile)
    {
        $tile->delete();
        return back()->with('success', 'Tile deleted successfully.');
    }
}
