<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('fq.question') ? 'invalid' : '' }}">
        <label class="form-label" for="question">{{ trans('cruds.fq.fields.question') }}</label>
        <textarea class="form-control" name="question" id="question" wire:model.defer="fq.question" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('fq.question') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.fq.fields.question_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('fq.answer') ? 'invalid' : '' }}">
        <label class="form-label required" for="answer">{{ trans('cruds.fq.fields.answer') }}</label>
        <textarea class="form-control" name="answer" id="answer" required wire:model.defer="fq.answer" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('fq.answer') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.fq.fields.answer_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.fqs.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>