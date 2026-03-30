<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('dontWeDo.title') ? 'invalid' : '' }}">
        <label class="form-label required" for="title">{{ trans('cruds.dontWeDo.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" required wire:model.defer="dontWeDo.title">
        <div class="validation-message">
            {{ $errors->first('dontWeDo.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.dontWeDo.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.dont_we_do_icon') ? 'invalid' : '' }}">
        <label class="form-label required" for="icon">{{ trans('cruds.dontWeDo.fields.icon') }}</label>
        <x-dropzone id="icon" name="icon" action="{{ route('admin.dont-we-dos.storeMedia') }}" collection-name="dont_we_do_icon" max-file-size="2" max-width="4096" max-height="4096" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.dont_we_do_icon') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.dontWeDo.fields.icon_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.dont-we-dos.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>