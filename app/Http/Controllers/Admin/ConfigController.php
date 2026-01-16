<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppConfig;
use Illuminate\Http\Request;

use App\Traits\UploadsImages;

class ConfigController extends Controller
{
    use UploadsImages;
    public function index()
    {
        $configs = AppConfig::all();
        return view('admin.config.index', compact('configs'));
    }

    public function update(Request $request)
    {
        // Simple update logic for now
        $data = $request->except('_token');

        // Handle file uploads if any keys end with _file
        foreach ($request->allFiles() as $key => $file) {
            $configKey = str_replace('_file', '', $key);
            $url = $this->uploadImage($file, 'config');

            AppConfig::updateOrCreate(
                ['key' => $configKey],
                ['value' => $url]
            );

            // Remove from data so it doesn't get processed as string below
            unset($data[$key]);
            unset($data[$configKey]);
        }

        foreach ($data as $key => $value) {
            if ($value === null)
                continue;
            AppConfig::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Configuration updated!');
    }
}
