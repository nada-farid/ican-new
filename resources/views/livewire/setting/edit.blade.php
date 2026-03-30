<form wire:submit.prevent="submit" class="pt-3">

    <div class="form-group {{ $errors->has('setting.site_name') ? 'invalid' : '' }}">
        <label class="form-label required" for="site_name">{{ trans('cruds.setting.fields.site_name') }}</label>
        <input class="form-control" type="text" name="site_name" id="site_name" required wire:model.defer="setting.site_name">
        <div class="validation-message">
            {{ $errors->first('setting.site_name') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.site_name_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.phone') ? 'invalid' : '' }}">
        <label class="form-label" for="phone">{{ trans('cruds.setting.fields.phone') }}</label>
        <input class="form-control" type="text" name="phone" id="phone" wire:model.defer="setting.phone">
        <div class="validation-message">
            {{ $errors->first('setting.phone') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.phone_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.email') ? 'invalid' : '' }}">
        <label class="form-label required" for="email">{{ trans('cruds.setting.fields.email') }}</label>
        <input class="form-control" type="email" name="email" id="email" required wire:model.defer="setting.email">
        <div class="validation-message">
            {{ $errors->first('setting.email') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.email_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.address') ? 'invalid' : '' }}">
        <label class="form-label required" for="address">{{ trans('cruds.setting.fields.address') }}</label>
        <input class="form-control" type="text" name="address" id="address" required wire:model.defer="setting.address">
        <div class="validation-message">
            {{ $errors->first('setting.address') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.address_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.home_short_description') ? 'invalid' : '' }}">
        <label class="form-label" for="home_short_description">{{ trans('cruds.setting.fields.home_short_description') }}</label>
        <textarea class="form-control" name="home_short_description" id="home_short_description" wire:model.defer="setting.home_short_description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.home_short_description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.home_short_description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.home_footer') ? 'invalid' : '' }}">
        <label class="form-label" for="home_footer">{{ trans('cruds.setting.fields.home_footer') }}</label>
        <textarea class="form-control" name="home_footer" id="home_footer" wire:model.defer="setting.home_footer" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.home_footer') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.home_footer_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.about_description') ? 'invalid' : '' }}">
        <label class="form-label" for="about_description">{{ trans('cruds.setting.fields.about_description') }}</label>
        <textarea class="form-control" name="about_description" id="about_description" wire:model.defer="setting.about_description" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.about_description') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.about_description_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.vision') ? 'invalid' : '' }}">
        <label class="form-label" for="vision">{{ trans('cruds.setting.fields.vision') }}</label>
        <textarea class="form-control" name="vision" id="vision" wire:model.defer="setting.vision" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.vision') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.vision_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.mission') ? 'invalid' : '' }}">
        <label class="form-label" for="mission">{{ trans('cruds.setting.fields.mission') }}</label>
        <textarea class="form-control" name="mission" id="mission" wire:model.defer="setting.mission" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.mission') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.mission_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.message') ? 'invalid' : '' }}">
        <label class="form-label" for="message">{{ trans('cruds.setting.fields.message') }}</label>
        <textarea class="form-control" name="message" id="message" wire:model.defer="setting.message" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.message') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.message_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.number_text') ? 'invalid' : '' }}">
        <label class="form-label" for="number_text">{{ trans('cruds.setting.fields.number_text') }}</label>
        <textarea class="form-control" name="number_text" id="number_text" wire:model.defer="setting.number_text" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.number_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.number_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_1_text') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_1_text">{{ trans('cruds.setting.fields.counter_1_text') }}</label>
        <input class="form-control" type="text" name="counter_1_text" id="counter_1_text" wire:model.defer="setting.counter_1_text">
        <div class="validation-message">
            {{ $errors->first('setting.counter_1_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_1_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_2_text') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_2_text">{{ trans('cruds.setting.fields.counter_2_text') }}</label>
        <input class="form-control" type="text" name="counter_2_text" id="counter_2_text" wire:model.defer="setting.counter_2_text">
        <div class="validation-message">
            {{ $errors->first('setting.counter_2_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_2_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_3_text') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_3_text">{{ trans('cruds.setting.fields.counter_3_text') }}</label>
        <input class="form-control" type="text" name="counter_3_text" id="counter_3_text" wire:model.defer="setting.counter_3_text">
        <div class="validation-message">
            {{ $errors->first('setting.counter_3_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_3_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_4_text') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_4_text">{{ trans('cruds.setting.fields.counter_4_text') }}</label>
        <input class="form-control" type="text" name="counter_4_text" id="counter_4_text" wire:model.defer="setting.counter_4_text">
        <div class="validation-message">
            {{ $errors->first('setting.counter_4_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_4_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_1_value') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_1_value">{{ trans('cruds.setting.fields.counter_1_value') }}</label>
        <input class="form-control" type="number" name="counter_1_value" id="counter_1_value" wire:model.defer="setting.counter_1_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.counter_1_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_1_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_2_value') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_2_value">{{ trans('cruds.setting.fields.counter_2_value') }}</label>
        <input class="form-control" type="number" name="counter_2_value" id="counter_2_value" wire:model.defer="setting.counter_2_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.counter_2_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_2_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_3_value') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_3_value">{{ trans('cruds.setting.fields.counter_3_value') }}</label>
        <input class="form-control" type="number" name="counter_3_value" id="counter_3_value" wire:model.defer="setting.counter_3_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.counter_3_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_3_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.counter_4_value') ? 'invalid' : '' }}">
        <label class="form-label" for="counter_4_value">{{ trans('cruds.setting.fields.counter_4_value') }}</label>
        <input class="form-control" type="number" name="counter_4_value" id="counter_4_value" wire:model.defer="setting.counter_4_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.counter_4_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.counter_4_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community') ? 'invalid' : '' }}">
        <label class="form-label" for="community">{{ trans('cruds.setting.fields.community') }}</label>
        <textarea class="form-control" name="community" id="community" wire:model.defer="setting.community" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.community') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_1_text') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_1_text">{{ trans('cruds.setting.fields.community_counter_1_text') }}</label>
        <input class="form-control" type="text" name="community_counter_1_text" id="community_counter_1_text" wire:model.defer="setting.community_counter_1_text">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_1_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_1_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_2_text') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_2_text">{{ trans('cruds.setting.fields.community_counter_2_text') }}</label>
        <input class="form-control" type="text" name="community_counter_2_text" id="community_counter_2_text" wire:model.defer="setting.community_counter_2_text">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_2_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_2_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_3_text') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_3_text">{{ trans('cruds.setting.fields.community_counter_3_text') }}</label>
        <input class="form-control" type="text" name="community_counter_3_text" id="community_counter_3_text" wire:model.defer="setting.community_counter_3_text">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_3_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_3_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_4_text') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_4_text">{{ trans('cruds.setting.fields.community_counter_4_text') }}</label>
        <input class="form-control" type="text" name="community_counter_4_text" id="community_counter_4_text" wire:model.defer="setting.community_counter_4_text">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_4_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_4_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_1_value') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_1_value">{{ trans('cruds.setting.fields.community_counter_1_value') }}</label>
        <input class="form-control" type="number" name="community_counter_1_value" id="community_counter_1_value" wire:model.defer="setting.community_counter_1_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_1_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_1_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_2_value') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_2_value">{{ trans('cruds.setting.fields.community_counter_2_value') }}</label>
        <input class="form-control" type="number" name="community_counter_2_value" id="community_counter_2_value" wire:model.defer="setting.community_counter_2_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_2_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_2_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_3_value') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_3_value">{{ trans('cruds.setting.fields.community_counter_3_value') }}</label>
        <input class="form-control" type="number" name="community_counter_3_value" id="community_counter_3_value" wire:model.defer="setting.community_counter_3_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_3_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_3_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.community_counter_4_value') ? 'invalid' : '' }}">
        <label class="form-label" for="community_counter_4_value">{{ trans('cruds.setting.fields.community_counter_4_value') }}</label>
        <input class="form-control" type="number" name="community_counter_4_value" id="community_counter_4_value" wire:model.defer="setting.community_counter_4_value" step="1">
        <div class="validation-message">
            {{ $errors->first('setting.community_counter_4_value') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.community_counter_4_value_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.honor_text') ? 'invalid' : '' }}">
        <label class="form-label" for="honor_text">{{ trans('cruds.setting.fields.honor_text') }}</label>
        <textarea class="form-control" name="honor_text" id="honor_text" wire:model.defer="setting.honor_text" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.honor_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.honor_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.setting_logo') ? 'invalid' : '' }}">
        <label class="form-label required" for="logo">{{ trans('cruds.setting.fields.logo') }}</label>
        <x-dropzone id="logo" name="logo" action="{{ route('admin.settings.storeMedia') }}" collection-name="setting_logo" max-file-size="10" max-width="119" max-height="68" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.setting_logo') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.logo_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('setting.contact_us_text') ? 'invalid' : '' }}">
        <label class="form-label required" for="contact_us_text">{{ trans('cruds.setting.fields.contact_us_text') }}</label>
        <textarea class="form-control" name="contact_us_text" id="contact_us_text" required wire:model.defer="setting.contact_us_text" rows="4"></textarea>
        <div class="validation-message">
            {{ $errors->first('setting.contact_us_text') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.contact_us_text_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.setting_home_about_pic_1') ? 'invalid' : '' }}">
        <label class="form-label" for="home_about_pic_1">{{ trans('cruds.setting.fields.home_about_pic_1') }}</label>
        <x-dropzone id="home_about_pic_1" name="home_about_pic_1" action="{{ route('admin.settings.storeMedia') }}" collection-name="setting_home_about_pic_1" max-file-size="20" max-width="370" max-height="370" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.setting_home_about_pic_1') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.home_about_pic_1_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.setting_home_about_pic_2') ? 'invalid' : '' }}">
        <label class="form-label" for="home_about_pic_2">{{ trans('cruds.setting.fields.home_about_pic_2') }}</label>
        <x-dropzone id="home_about_pic_2" name="home_about_pic_2" action="{{ route('admin.settings.storeMedia') }}" collection-name="setting_home_about_pic_2" max-file-size="20" max-width="250" max-height="250" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.setting_home_about_pic_2') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.home_about_pic_2_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.setting_home_adv') ? 'invalid' : '' }}">
        <label class="form-label required" for="home_adv">{{ trans('cruds.setting.fields.home_adv') }}</label>
        <x-dropzone id="home_adv" name="home_adv" action="{{ route('admin.settings.storeMedia') }}" collection-name="setting_home_adv" max-file-size="20" max-width="380" max-height="380" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.setting_home_adv') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.home_adv_helper') }}
        </div>
    </div>
    <div class="form-group {{ $errors->has('mediaCollections.setting_honor_img') ? 'invalid' : '' }}">
        <label class="form-label" for="honor_img">{{ trans('cruds.setting.fields.honor_img') }}</label>
        <x-dropzone id="honor_img" name="honor_img" action="{{ route('admin.settings.storeMedia') }}" collection-name="setting_honor_img" max-file-size="20" max-width="380" max-height="380" max-files="1" />
        <div class="validation-message">
            {{ $errors->first('mediaCollections.setting_honor_img') }}
        </div>
        <div class="help-block">
            {{ trans('cruds.setting.fields.honor_img_helper') }}
        </div>
    </div>

    <div class="form-group">
        <button class="btn btn-indigo mr-2" type="submit">
            {{ trans('global.save') }}
        </button>
        <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
            {{ trans('global.cancel') }}
        </a>
    </div>
</form>