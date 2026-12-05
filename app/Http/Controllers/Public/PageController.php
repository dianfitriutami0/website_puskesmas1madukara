<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\OrganizationStructure;
use App\Models\ServiceType;
use App\Models\ServiceCharter;
use App\Models\ServiceQuality;
use Illuminate\Http\Request;

class PageController extends Controller
{
        public function profile()
    {
        $profile  = \App\Models\Profile::first();
        $settings = \App\Models\SiteSetting::allAsArray();

        return view('public.pages.profile', compact('profile', 'settings'));
    }

    public function visionMission()
    {
        $profile  = Profile::first();
        $settings = \App\Models\SiteSetting::allAsArray();

        return view('public.pages.vision-mission', compact('profile', 'settings'));
    }

    public function organizationStructure()
    {
        $settings = \App\Models\SiteSetting::allAsArray();

        return view('public.pages.organization-structure', compact('settings'));
    }

    public function serviceTypes()
    {
        $settings = \App\Models\SiteSetting::allAsArray();

        return view('public.service-types.index', compact('settings'));
    }

    public function serviceTypeDetail($slug)
    {
        $service = ServiceType::where('slug', $slug)->firstOrFail();
        return view('public.pages.service-type-detail', compact('service'));
    }

    public function serviceCharter()
    {
        $charter = ServiceCharter::first();
        return view('public.pages.service-charter', compact('charter'));
    }

    public function serviceQuality()
    {
        $quality = ServiceQuality::first();
        return view('public.pages.service-quality', compact('quality'));
    }

    public function complaintFlow()
{
    $flow     = \App\Models\ComplaintFlow::first();
    $settings = \App\Models\SiteSetting::allAsArray();

    return view('public.complaint-flow', compact('flow', 'settings'));
}

public function complaintMechanism()
{
    $mechanism = \App\Models\ComplaintMechanism::first();
    $settings  = \App\Models\SiteSetting::allAsArray();

    return view('public.complaint-mechanism', compact('mechanism', 'settings'));
}
}
