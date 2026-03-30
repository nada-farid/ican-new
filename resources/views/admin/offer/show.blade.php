@extends('layouts.admin')
@section('content')
<div class="row">
    <div class="card bg-blueGray-100">
        <div class="card-header">
            <div class="card-header-container">
                <h6 class="card-title">
                    {{ trans('global.view') }}
                    {{ trans('cruds.offer.title_singular') }}:
                    {{ trans('cruds.offer.fields.id') }}
                    {{ $offer->id }}
                </h6>
            </div>
        </div>

        <div class="card-body">
            <div class="pt-3">
                <table class="table table-view">
                    <tbody class="bg-white">
                        <tr>
                            <th>
                                {{ trans('cruds.offer.fields.id') }}
                            </th>
                            <td>
                                {{ $offer->id }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.offer.fields.title') }}
                            </th>
                            <td>
                                {{ $offer->title }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.offer.fields.description') }}
                            </th>
                            <td>
                                {{ $offer->description }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                {{ trans('cruds.offer.fields.icon') }}
                            </th>
                            <td>
                                @foreach($offer->icon as $key => $entry)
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
                @can('offer_edit')
                    <a href="{{ route('admin.offers.edit', $offer) }}" class="btn btn-indigo mr-2">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary">
                    {{ trans('global.back') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection