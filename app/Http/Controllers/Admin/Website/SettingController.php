<?php

namespace App\Http\Controllers\Admin\Website;

use Illuminate\Http\Request;
use App\Models\Website\Setting;
use App\Http\Controllers\Controller;

require_once app_path('Helpers/image.php');

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:setting-view')->only(['index']);
        $this->middleware('permission:setting-edit')->only(['update']);
    }

    public function index()
    {
        $setting = Setting::firstOrCreate([]);
        return view('admin.website.settings.index', compact('setting'));
    }

    public function update(Request $request, Setting $setting)
    {
        $request->validate([
            'company_name'      => 'nullable|string|max:255',
            'phone'             => 'nullable|string|max:255',
            'whatsapp_number'   => 'nullable|string|max:255',
            'linkedin_url'      => 'nullable|url|max:255',
            'email'             => 'nullable|email|max:255',
            'address'           => 'nullable|string',
            'facebook_url'      => 'nullable|url|max:255',
            'footer_text'       => 'nullable|string|max:255',
            'office_hours'      => 'nullable|string|max:255',
            'youtube_url'       => 'nullable|url|max:255',
            'google_map_url'    => 'nullable|string',
            'instagram_url'     => 'nullable|url|max:255',
            'short_description' => 'nullable|string',
            'main_logo'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'alternative_logo'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon'           => 'nullable|image|mimes:ico,png,jpg|max:2048',
        ]);

        $data = $request->except(['_token', '_method', 'main_logo', 'alternative_logo', 'favicon']);

        $setting = Setting::firstOrCreate([]);

        if ($request->hasFile('main_logo')) {
            delete_image($setting->main_logo);
            $data['main_logo'] = image_upload($request->file('main_logo'), 'logos');
        }
        if ($request->hasFile('alternative_logo')) {
            delete_image($setting->alternative_logo);
            $data['alternative_logo'] = image_upload($request->file('alternative_logo'), 'logos');
        }
        if ($request->hasFile('favicon')) {
            delete_image($setting->favicon);
            $data['favicon'] = image_upload($request->file('favicon'), 'logos');
        }
        $setting->update($data);

        return back()->with('success', 'Website settings updated successfully!');
    }
}
