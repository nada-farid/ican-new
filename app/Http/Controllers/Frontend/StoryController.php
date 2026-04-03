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
        $story->load(['user', 'category', 'comments' => function ($q) {
            $q->whereNotNull('body')->latest()->with('user:id,name');
        }]);
        $story->loadCount([
            'likes',
            'storyShares',
            'comments as comments_with_body_count' => fn ($q) => $q->whereNotNull('body'),
        ]);

        $liked = false;
        $shared = false;
        if (auth()->check()) {
            $liked = auth()->user()->likes()->where('story_id', $story->id)->exists();
            $shared = auth()->user()->storyShares()->where('story_id', $story->id)->exists();
        }

        return view('frontend.story', compact('story', 'liked', 'shared'));
    }
}