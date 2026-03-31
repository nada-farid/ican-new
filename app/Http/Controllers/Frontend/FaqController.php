<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Fq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    //
    public function faq(){
        $fqs = Fq::all();       
        return view('frontend.faq',compact('fqs'));
    }
}