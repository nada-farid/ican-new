@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-white">
        <div class="card-header border-b border-blueGray-200">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('cruds.dontWeDo.title_singular') }}
                    {{ trans('global.list') }}
                </h6>

                @can('dont_we_do_create')
                    <a class="btn btn-indigo" href="{{ route('admin.dont-we-dos.create') }}">
                        {{ trans('global.add') }} {{ trans('cruds.dontWeDo.title_singular') }}
                    </a>
                @endcan
            </div>
        </div>
        @livewire('dont-we-do.index')

    </div>
</div>
@endsection