@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.honorObjective.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('honor_objective_create')
                    <a class="btn btn-indigo" href="{{ route('admin.honor-objectives.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.honorObjective.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('honor-objective.index')

    </div>
</div>
@endsection