<?php

namespace Skynettechnologies\Skynetaccessibilityscanner;

use Backend\Facades\Backend;
use DateTime;
use DateTimeZone;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name'        => 'SkynetAccessibility Scanner',
            'description' => "Scan, monitor, and identify website accessibility issues across WCAG 2.0, 2.1, 2.2, ADA, Section 508, EN 301 549, UK Equality Act, Australian DDA, and Canada ACA. Get simple issue highlights with recommended fixes.",
            'author'      => 'Skynet Technologies USA LLC',
            'icon'        => 'icon-universal-access'
        ];
    }

    public function registerNavigation()
    {
        return [
            'skynetaccessibilityscanner' => [
                'label'       => 'SkynetAccessibility Scanner',
                'url'         => Backend::url('skynettechnologies/skynetaccessibilityscanner/dashboard'),
                'icon'        => 'icon-eye',
                'permissions' => ['skynettechnologies.skynetaccessibilityscanner.*'],
                'order'       => 1000,
            ]
        ];
    }

    public function registerPermissions()
    {
        return [
            'skynettechnologies.skynetaccessibilityscanner.*' => [
                'tab'   => 'SkynetAccessibility Scanner',
                'label' => 'Access all plugin features'
            ]
        ];
    }
    public function boot()
    {
      
     \Route::get(
            '/skynetaccessibilityscanner/scanner',
            'Skynettechnologies\Skynetaccessibilityscanner\Controllers\Dashboard@scanner'
        )->middleware('web');
        // \Route::get('/skynetaccessibilityscanner/scanner', function () {
        //         return view('skynettechnologies.skynetaccessibilityscanner::scanner');
        //     });
          
     }


}
