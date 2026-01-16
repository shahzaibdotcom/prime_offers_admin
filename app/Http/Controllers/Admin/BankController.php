<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Traits\UploadsImages;

class BankController extends Controller
{
    use UploadsImages;
    public function index()
    {
        $banks = Bank::orderBy('name')->get();
        return view('admin.banks.index', compact('banks'));
    }

    public function create()
    {
        return view('admin.banks.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'primary_color' => 'required|string|max:20',
            'logo' => 'nullable|string',
            'logo_file' => 'nullable|image|max:1024'
        ]);

        if ($request->hasFile('logo_file')) {
            $data['logo'] = $this->uploadImage($request->file('logo_file'), 'banks');
        }

        $data['slug'] = Str::slug($data['name']);

        Bank::create($data);

        return redirect()->route('admin.banks.index')->with('success', 'Bank created successfully.');
    }

    public function edit(Bank $bank)
    {
        return view('admin.banks.edit', compact('bank'));
    }

    public function update(Request $request, Bank $bank)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'primary_color' => 'required|string|max:20',
            'logo' => 'nullable|string',
            'logo_file' => 'nullable|image|max:1024'
        ]);

        if ($request->hasFile('logo_file')) {
            $this->deleteOldImage($bank->logo);
            $data['logo'] = $this->uploadImage($request->file('logo_file'), 'banks');
        }

        $data['slug'] = Str::slug($data['name']);

        $bank->update($data);

        return redirect()->route('admin.banks.index')->with('success', 'Bank updated successfully.');
    }

    public function destroy(Bank $bank)
    {
        $bank->delete();
        return redirect()->route('admin.banks.index')->with('success', 'Bank deleted successfully.');
    }
}
