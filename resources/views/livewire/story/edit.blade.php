<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('story.title') ? 'invalid' : '' }}">
        <label class="form-label required" for="title">{{ trans('cruds.story.fields.title') }}</label>
        <input class="form-control" type="text" name="title" id="title" required wire:model.defer="story.title">
        <div class="validation-message">
            {{ $errors->first('story.title') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.title_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('story.description') ? 'invalid' : '' }}">
        <label class="form-label required" for="description">{{ trans('cruds.story.fields.description') }}</label>
        <textarea class="form-control" name="description" id="description" required wire:model.defer="story.description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('story.description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('story.admin_reply') ? 'invalid' : '' }}">
        <label class="form-label" for="admin_reply">{{ trans('cruds.story.fields.admin_reply') }}</label>
        <textarea class="form-control" name="admin_reply" id="admin_reply" rows="3" wire:model.defer="story.admin_reply"></textarea>
        <div class="validation-message">
            {{ $errors->first('story.admin_reply') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.admin_reply_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.story_image') ? 'invalid' : '' }}">
        <label class="form-label" for="image">{{ trans('cruds.story.fields.image') }}</label>
        <x-dropzone id="image" name="image" action="{{ route('admin.stories.storeMedia') }}" collection-name="story_image" max-file-size="20" max-width="400" max-height="300" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.story_image') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.image_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('story.user_id') ? 'invalid' : '' }}">
        <label class="form-label" for="user">{{ trans('cruds.story.fields.user') }}</label>
        <x-select-list class="form-control" id="user" name="user" :options="$this->listsForFields['user']" wire:model="story.user_id" />
        <div class="validation-message">
            {{ $errors->first('story.user_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.user_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('story.category_id') ? 'invalid' : '' }}">
        <label class="form-label" for="category">{{ trans('cruds.story.fields.category') }}</label>
        <x-select-list class="form-control" id="category" name="category" :options="$this->listsForFields['category']" wire:model="story.category_id" />
        <div class="validation-message">
            {{ $errors->first('story.category_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.category_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('story.type') ? 'invalid' : '' }}">
        <label class="form-label required">{{ trans('cruds.story.fields.type') }}</label>
        <select class="form-control" wire:model="story.type">
            <option value="null" disabled>{{ trans('global.pleaseSelect') }}...</option>
            @foreach($this->listsForFields['type'] as $key => $value)
                <option value="{{ $key }}">{{ $value }}</option>
            @endforeach
        </select>
        <div class="validation-message">
            {{ $errors->first('story.type') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.type_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('story.featured') ? 'invalid' : '' }}">
        <input class="form-control" type="checkbox" name="featured" id="featured" wire:model.defer="story.featured">
        <label class="form-label inline ml-1" for="featured">{{ trans('cruds.story.fields.featured') }}</label>
        <div class="validation-message">
            {{ $errors->first('story.featured') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.story.fields.featured_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.stories.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>