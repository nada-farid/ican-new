<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('slider.title') ? 'invalid' : '' }}">
        <label class="form-label required" for="title">{{ trans('cruds.slider.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" required wire:model.defer="slider.title">
        <div class="validation-message">
            {{ $errors->first('slider.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.slider.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('slider.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.slider.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="slider.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('slider.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.slider.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.slider_image') ? 'invalid' : '' }}">
        <label class="form-label required" for="image">{{ trans('cruds.slider.fields.image') }}</label>
        <x-dropzone id="image" name="image" action="{{ route('admin.sliders.storeMedia') }}" collection-name="slider_image" max-file-size="20" max-width="1440" max-height="708" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.slider_image') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.slider.fields.image_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('slider.button_1_text') ? 'invalid' : '' }}">
        <label class="form-label" for="button_1_text">{{ trans('cruds.slider.fields.button_1_text') }}</label>
        <input class="form-control" type="text" name="button_1_text" id="button_1_text" wire:model.defer="slider.button_1_text">
        <div class="validation-message">
            {{ $errors->first('slider.button_1_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.slider.fields.button_1_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('slider.button_1_link') ? 'invalid' : '' }}">
        <label class="form-label" for="button_1_link">{{ trans('cruds.slider.fields.button_1_link') }}</label>
        <input class="form-control" type="text" name="button_1_link" id="button_1_link" wire:model.defer="slider.button_1_link">
        <div class="validation-message">
            {{ $errors->first('slider.button_1_link') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.slider.fields.button_1_link_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('slider.button_2_text') ? 'invalid' : '' }}">
        <label class="form-label" for="button_2_text">{{ trans('cruds.slider.fields.button_2_text') }}</label>
        <input class="form-control" type="text" name="button_2_text" id="button_2_text" wire:model.defer="slider.button_2_text">
        <div class="validation-message">
            {{ $errors->first('slider.button_2_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.slider.fields.button_2_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('slider.button_2_link') ? 'invalid' : '' }}">
        <label class="form-label" for="button_2_link">{{ trans('cruds.slider.fields.button_2_link') }}</label>
        <input class="form-control" type="text" name="button_2_link" id="button_2_link" wire:model.defer="slider.button_2_link">
        <div class="validation-message">
            {{ $errors->first('slider.button_2_link') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.slider.fields.button_2_link_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.sliders.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>