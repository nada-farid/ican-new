<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('care.title') ? 'invalid' : '' }}">
        <label class="form-label required" for="title">{{ trans('cruds.care.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" required wire:model.defer="care.title">
        <div class="validation-message">
            {{ $errors->first('care.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.care.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('care.description') ? 'invalid' : '' }}">
        <label class="form-label required" for="description">{{ trans('cruds.care.fields.description') }}</label>
        <input class="form-control" type="text" name="description" id="description" required wire:model.defer="care.description">
        <div class="validation-message">
            {{ $errors->first('care.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.care.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.care_icon') ? 'invalid' : '' }}">
        <label class="form-label" for="icon">{{ trans('cruds.care.fields.icon') }}</label>
        <x-dropzone id="icon" name="icon" action="{{ route('admin.cares.storeMedia') }}" collection-name="care_icon" max-file-size="2" max-width="4096" max-height="4096" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.care_icon') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.care.fields.icon_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.cares.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>