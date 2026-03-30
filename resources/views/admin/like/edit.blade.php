@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.like.title_singular') }}:
                    {{ trans('cruds.like.fields.id') }}
                    {{ $like->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('like.edit', [$like])
        </div>
    </div>
</div>
@endsection