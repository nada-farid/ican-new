<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Story;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class StoryController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('story_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.story.index');
    }

    public function create()
    {
        abort_if(Gate::denies('story_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.story.create');
    }

    public function edit(Story $story)
    {
        abort_if(Gate::denies('story_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.story.edit', compact('story'));
    }

    public function show(Story $story)
    {
        abort_if(Gate::denies('story_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $story->load('user', 'category');

        return view('admin.story.show', compact('story'));
    }

    public function storeMedia(Request $request)
    {
        abort_if(Gate::none(['story_create', 'story_edit']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if ($request->has('size')) {
            $this->validate($request, [
                'file' => 'max:' . $request->input('size') * 1024,
            ]);
        }
        if (request()->has('max_width') || request()->has('max_height')) {
            $this->validate(request(), [
                'file' => sprintf(
                    'image|dimensions:max_width=%s,max_height=%s',
                    request()->input('max_width', 100000),
                    request()->input('max_height', 100000)
                ),
            ]);
        }

        $model                     = new Story();
        $model->id                 = $request->input('model_id', 0);
        $model->exists             = true;
        $media                     = $model->addMediaFromRequest('file')->toMediaCollection($request->input('collection_name'));
        $media->wasRecentlyCreated = true;

        return response()->json(compact('media'), Response::HTTP_CREATED);
    }
}
