@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.dontWeDo.title_singular') }}:
                    {{ trans('cruds.dontWeDo.fields.id') }}
                    {{ $dontWeDo->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('dont-we-do.edit', [$dontWeDo])
        </div>
    </div>
</div>
@endsection