<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Honor;
use App\Models\HonorSystem;
use App\Models\HonorObjective;
use App\Models\DontWeDo;

class HonorController extends Controller
{
    public function honored()
    {
        $honors = Honor::all();
        $honorSystems = HonorSystem::all();
        $honorObjectives = HonorObjective::all();
        $dontWeDos = DontWeDo::all();

        return view('frontend.honored', compact('honors', 'honorSystems', 'honorObjectives', 'dontWeDos'));
    }
}