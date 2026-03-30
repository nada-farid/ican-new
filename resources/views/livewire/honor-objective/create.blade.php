<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('honorObjective.title') ? 'invalid' : '' }}">
        <label class="form-label required" for="title">{{ trans('cruds.honorObjective.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" required wire:model.defer="honorObjective.title">
        <div class="validation-message">
            {{ $errors->first('honorObjective.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.honorObjective.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('honorObjective.description') ? 'invalid' : '' }}">
        <label class="form-label required" for="description">{{ trans('cruds.honorObjective.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" required wire:model.defer="honorObjective.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('honorObjective.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.honorObjective.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.honor_objective_image') ? 'invalid' : '' }}">
        <label class="form-label required" for="image">{{ trans('cruds.honorObjective.fields.image') }}</label>
        <x-dropzone id="image" name="image" action="{{ route('admin.honor-objectives.storeMedia') }}" collection-name="honor_objective_image" max-file-size="2" max-width="400" max-height="200" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.honor_objective_image') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.honorObjective.fields.image_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.honor-objectives.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>