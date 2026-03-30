@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.story.title_singular') }}:
                    {{ trans('cruds.story.fields.id') }}
                    {{ $story->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.id') }}
                            </th>
                            <td>
                                {{ $story->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.title') }}
                            </th>
                            <td>
                                {{ $story->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.description') }}
                            </th>
                            <td>
                                {{ $story->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.image') }}
                            </th>
                            <td>
                                @foreach($story->image as $key => $entry)
                                    <a class="link-photo" href="{{ $entry['url'] }}">
                                        <img src="{{ $entry['preview_thumbnail'] }}" alt="{{ $entry['name'] }}" title="{{ $entry['name'] }}">
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.user') }}
                            </th>
                            <td>
                                @if($story->user)
                                    <span class="badge badge-relationship">{{ $story->user->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.category') }}
                            </th>
                            <td>
                                @if($story->category)
                                    <span class="badge badge-relationship">{{ $story->category->title ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.type') }}
                            </th>
                            <td>
                                {{ $story->type_label }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.story.fields.featured') }}
                            </th>
                            <td>
                                <input class="disabled:opacity-50 disabled:cursor-not-allowed" type="checkbox" disabled {{ $story->featured ? 'checked' : '' }}>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('story_edit')
                    <a href="{{ route('admin.stories.edit', $story) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.stories.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection