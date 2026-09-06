<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redirect;

class ArtisanController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:maintenance-on', ['only' => ['maintenanceOn']]);
        $this->middleware('permission:maintenance-off', ['only' => ['maintenanceOff']]);
    }

    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('route:clear');
            Artisan::call('view:clear');
            Artisan::call('optimize:clear');
            return Redirect::back()->with('success', 'Application cache, configuration, routes, and views cleared successfully!');
        } catch (\Exception $e) {
            return Redirect::back()->with('error', 'Error clearing cache: ' . $e->getMessage());
        }
    }

    public function linkStorage()
    {
        try {
            Artisan::call('storage:link');
            return Redirect::back()->with('success', 'Storage link created/refreshed successfully!');
        } catch (\Exception $e) {
            return Redirect::back()->with('error', 'Error creating storage link: ' . $e->getMessage());
        }
    }

    public function maintenanceOn(Request $request)
    {
        Artisan::call('down');
        return redirect()->route('dashboard')->with('success', 'Maintenance mode On successfully!');
    }

    public function maintenanceOff(Request $request)
    {
        Artisan::call('up');
        return redirect()->route('dashboard')->with('success', 'Maintenance mode Off successfully!');
    }
}
