@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.honorSystem.title_singular') }}:
                    {{ trans('cruds.honorSystem.fields.id') }}
                    {{ $honorSystem->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.honorSystem.fields.id') }}
                            </th>
                            <td>
                                {{ $honorSystem->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.honorSystem.fields.title') }}
                            </th>
                            <td>
                                {{ $honorSystem->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.honorSystem.fields.description') }}
                            </th>
                            <td>
                                {{ $honorSystem->description }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('honor_system_edit')
                    <a href="{{ route('admin.honor-systems.edit', $honorSystem) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.honor-systems.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection