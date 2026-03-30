@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.honorSystem.title_singular') }}:
                    {{ trans('cruds.honorSystem.fields.id') }}
                    {{ $honorSystem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('honor-system.edit', [$honorSystem])
        </div>
    </div>
</div>
@endsection