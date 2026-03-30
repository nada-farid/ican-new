<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('comment.user_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="user">{{ trans('cruds.comment.fields.user') }}</label>
        <x-select-list class="form-control" required id="user" name="user" :options="$this->listsForFields['user']" wire:model="comment.user_id" />
        <div class="validation-message">
            {{ $errors->first('comment.user_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.comment.fields.user_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('comment.story_id') ? 'invalid' : '' }}">
        <label class="form-label required" for="story">{{ trans('cruds.comment.fields.story') }}</label>
        <x-select-list class="form-control" required id="story" name="story" :options="$this->listsForFields['story']" wire:model="comment.story_id" />
        <div class="validation-message">
            {{ $errors->first('comment.story_id') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.comment.fields.story_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.comments.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>