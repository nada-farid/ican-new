<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('offer.title') ? 'invalid' : '' }}">
        <label class="form-label required" for="title">{{ trans('cruds.offer.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" required wire:model.defer="offer.title">
        <div class="validation-message">
            {{ $errors->first('offer.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.offer.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('offer.description') ? 'invalid' : '' }}">
        <label class="form-label" for="description">{{ trans('cruds.offer.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" wire:model.defer="offer.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('offer.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.offer.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.offer_icon') ? 'invalid' : '' }}">
        <label class="form-label" for="icon">{{ trans('cruds.offer.fields.icon') }}</label>
        <x-dropzone id="icon" name="icon" action="{{ route('admin.offers.storeMedia') }}" collection-name="offer_icon" max-file-size="7" max-width="4096" max-height="4096" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.offer_icon') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.offer.fields.icon_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.offers.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>