@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.story.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('story_create')
                    <a class="btn btn-indigo" href="{{ route('admin.stories.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.story.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('story.index')

    </div>
</div>
@endsection