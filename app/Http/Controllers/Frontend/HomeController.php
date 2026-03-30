<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Care;
use App\Models\Director;
use App\Models\Gallery;
use App\Models\HawkamCategory;
use App\Models\Hawkma;
use App\Models\Honor;
use App\Models\Neww;
use App\Models\Offer;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Report;
use App\Models\ReportCategory;
use App\Models\SaidAboutUs;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Story;
use App\Models\Strategy;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    //
    public function index()
    {
        $sliders = Slider::all();
        $care = Care::all();
        $offers = Offer::all();
        $stories = Story::all();
        $honors = Honor::all();
        return view('frontend.index', compact('sliders','care','offers','stories','honors'));
    }

    public function about()
    {
       
        return view('frontend.about');
    }

    public function cache()
    {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');

        Artisan::call('storage:link');
    }
}
