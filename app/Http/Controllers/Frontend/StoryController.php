<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Story;
use App\Models\StoryShare;
use App\Models\User;
use Illuminate\Http\Request;

class StoryController extends Controller
{
    public function community(Request $request)
    {
        $query = Story::query()
            ->with(['user'])
            ->withCount([
                'comments as comments_with_body_count' => fn ($q) => $q->whereNotNull('body'),
            ]);

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($w) use ($search) {
                $w->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $stories = $query->latest()->paginate(10)->withQueryString();

        $latestTopics = Story::query()
            ->latest()
            ->limit(10)
            ->get(['id', 'title']);

        $stats = [
            [
                'value' => User::where('user_type', User::TYPE_USER)->count(),
                'label' => 'الأعضاء المسجلين في المجتمع',
            ],
            [
                'value' => User::where('user_type', User::TYPE_STAFF)->count(),
                'label' => 'مستشار للنصائح والمساعدة',
            ],
            [
                'value' => Story::where('type', 'story')->count(),
                'label' => 'قصة تمت مشاركتها',
            ],
            [
                'value' => Comment::whereNotNull('body')->count() + StoryShare::query()->count(),
                'label' => 'تعليق ومشاركة فعلية',
            ],
        ];

        return view('frontend.community', compact('stories', 'stats', 'latestTopics'));
    }

    public function stories()
    {
        $stories = Story::query()
            ->where('type', 'story')
            ->where('featured', true)
            ->latest()
            ->get();

        return view('frontend.stories', compact('stories'));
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