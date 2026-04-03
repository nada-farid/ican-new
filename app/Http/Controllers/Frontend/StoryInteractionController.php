<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Story;
use App\Models\StoryShare;
use Illuminate\Http\Request;

class StoryInteractionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggleLike(Story $story)
    {
        $user = auth()->user();

        $like = Like::query()
            ->where('user_id', $user->id)
            ->where('story_id', $story->id)
            ->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::query()->create([
                'user_id'  => $user->id,
                'story_id' => $story->id,
            ]);
            $liked = true;
        }

        return response()->json([
            'liked'       => $liked,
            'likes_count' => $story->likes()->count(),
        ]);
    }

    public function storeComment(Request $request, Story $story)
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment = Comment::query()->create([
            'user_id'  => auth()->id(),
            'story_id' => $story->id,
            'body'     => $validated['body'],
        ]);

        $comment->load(['user:id,name']);

        return response()->json([
            'comments_count' => $story->comments()->whereNotNull('body')->count(),
            'comment'        => [
                'body'      => $comment->body,
                'user_name' => $comment->user->name,
            ],
        ]);
    }

    public function toggleShare(Story $story)
    {
        $user = auth()->user();

        $share = StoryShare::query()
            ->where('user_id', $user->id)
            ->where('story_id', $story->id)
            ->first();

        if ($share) {
            $share->delete();
            $shared = false;
        } else {
            StoryShare::query()->create([
                'user_id'  => $user->id,
                'story_id' => $story->id,
            ]);
            $shared = true;
        }

        return response()->json([
            'shared'        => $shared,
            'shares_count'  => $story->storyShares()->count(),
        ]);
    }
}
