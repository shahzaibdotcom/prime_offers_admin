<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::paginate(10);
        return view('admin.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:locations,name',
            'is_active' => 'boolean'
        ]);

        $data['slug'] = \Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        Location::create($data);
        return redirect()->route('admin.locations.index')->with('success', 'Location created successfully');
    }

    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'name' => 'required|unique:locations,name,' . $location->id,
            'is_active' => 'boolean'
        ]);

        $data['slug'] = \Str::slug($data['name']);
        $data['is_active'] = $request->has('is_active');

        $location->update($data);
        return redirect()->route('admin.locations.index')->with('success', 'Location updated successfully');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return back()->with('success', 'Location deleted.');
    }
}
