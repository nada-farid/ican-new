<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('honorSystem.title') ? 'invalid' : '' }}">
        <label class="form-label required" for="title">{{ trans('cruds.honorSystem.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" required wire:model.defer="honorSystem.title">
        <div class="validation-message">
            {{ $errors->first('honorSystem.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.honorSystem.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('honorSystem.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.honorSystem.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="honorSystem.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('honorSystem.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.honorSystem.fields.description_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.honor-systems.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>