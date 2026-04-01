<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Story;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function stories()
    {
        $stories = Story::all();
        return view('frontend.stories',compact('stories'));
    }
    public function story(Story $story)
    {
        return view('frontend.story',compact('story'));
    }
}