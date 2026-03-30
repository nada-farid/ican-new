@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.honorSystem.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('honor_system_create')
                    <a class="btn btn-indigo" href="{{ route('admin.honor-systems.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.honorSystem.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('honor-system.index')

    </div>
</div>
@endsection