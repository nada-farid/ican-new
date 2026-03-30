@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.edit') }}
                    {{ trans('cruds.fq.title_singular') }}:
                    {{ trans('cruds.fq.fields.id') }}
                    {{ $fq->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            @livewire('fq.edit', [$fq])
        </div>
    </div>
</div>
@endsection