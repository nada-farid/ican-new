@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.honorObjective.title_singular') }}:
                    {{ trans('cruds.honorObjective.fields.id') }}
                    {{ $honorObjective->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.honorObjective.fields.id') }}
                            </th>
                            <td>
                                {{ $honorObjective->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.honorObjective.fields.title') }}
                            </th>
                            <td>
                                {{ $honorObjective->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.honorObjective.fields.description') }}
                            </th>
                            <td>
                                {{ $honorObjective->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.honorObjective.fields.image') }}
                            </th>
                            <td>
                                @foreach($honorObjective->image as $key => $entry)
                                    <a class="link-photo" href="{{ $entry['url'] }}">
                                        <img src="{{ $entry['preview_thumbnail'] }}" alt="{{ $entry['name'] }}" title="{{ $entry['name'] }}">
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="form-group">
                @can('honor_objective_edit')
                    <a href="{{ route('admin.honor-objectives.edit', $honorObjective) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.honor-objectives.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection