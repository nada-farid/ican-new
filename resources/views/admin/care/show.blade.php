@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.care.title_singular') }}:
                    {{ trans('cruds.care.fields.id') }}
                    {{ $care->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.care.fields.id') }}
                            </th>
                            <td>
                                {{ $care->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.care.fields.title') }}
                            </th>
                            <td>
                                {{ $care->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.care.fields.description') }}
                            </th>
                            <td>
                                {{ $care->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.care.fields.icon') }}
                            </th>
                            <td>
                                @foreach($care->icon as $key => $entry)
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
                @can('care_edit')
                    <a href="{{ route('admin.cares.edit', $care) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.cares.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection