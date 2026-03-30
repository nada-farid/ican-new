@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.like.title_singular') }}:
                    {{ trans('cruds.like.fields.id') }}
                    {{ $like->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.like.fields.id') }}
                            </th>
                            <td>
                                {{ $like->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.like.fields.user') }}
                            </th>
                            <td>
                                @if($like->user)
                                    <span class="badge badge-relationship">{{ $like->user->name ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.like.fields.story') }}
                            </th>
                            <td>
                                @if($like->story)
                                    <span class="badge badge-relationship">{{ $like->story->title ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('like_edit')
                    <a href="{{ route('admin.likes.edit', $like) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.likes.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection