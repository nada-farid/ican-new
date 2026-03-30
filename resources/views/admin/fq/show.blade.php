@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.fq.title_singular') }}:
                    {{ trans('cruds.fq.fields.id') }}
                    {{ $fq->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.fq.fields.id') }}
                            </th>
                            <td>
                                {{ $fq->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.fq.fields.question') }}
                            </th>
                            <td>
                                {{ $fq->question }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.fq.fields.answer') }}
                            </th>
                            <td>
                                {{ $fq->answer }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('fq_edit')
                    <a href="{{ route('admin.fqs.edit', $fq) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.fqs.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection