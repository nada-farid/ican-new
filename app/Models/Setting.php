<?php

namespace App\Models;

use App\Support\HasAdvancedFilter;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Setting extends Model implements HasMedia
{
    use HasFactory, HasAdvancedFilter, InteractsWithMedia;

    public $table = 'settings';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $appends = [
        'logo',
        'home_about_pic_1',
        'home_about_pic_2',
        'home_adv',
        'honor_img',
    ];

    protected $fillable = [
        'site_name',
        'phone',
        'email',
        'address',
        'home_short_description',
        'home_footer',
        'about_description',
        'vision',
        'mission',
        'message',
        'number_text',
        'counter_1_text',
        'counter_2_text',
        'counter_3_text',
        'counter_4_text',
        'counter_1_value',
        'counter_2_value',
        'counter_3_value',
        'counter_4_value',
        'community',
        'community_counter_1_text',
        'community_counter_2_text',
        'community_counter_3_text',
        'community_counter_4_text',
        'community_counter_1_value',
        'community_counter_2_value',
        'community_counter_3_value',
        'community_counter_4_value',
        'honor_text',
        'contact_us_text',
    ];

    public $orderable = [
        'id',
        'site_name',
        'phone',
        'email',
        'address',
        'home_short_description',
        'home_footer',
        'about_description',
        'vision',
        'mission',
        'message',
        'number_text',
        'counter_1_text',
        'counter_2_text',
        'counter_3_text',
        'counter_4_text',
        'counter_1_value',
        'counter_2_value',
        'counter_3_value',
        'counter_4_value',
        'community',
        'community_counter_1_text',
        'community_counter_2_text',
        'community_counter_3_text',
        'community_counter_4_text',
        'community_counter_1_value',
        'community_counter_2_value',
        'community_counter_3_value',
        'community_counter_4_value',
        'honor_text',
        'contact_us_text',
    ];

    public $filterable = [
        'id',
        'site_name',
        'phone',
        'email',
        'address',
        'home_short_description',
        'home_footer',
        'about_description',
        'vision',
        'mission',
        'message',
        'number_text',
        'counter_1_text',
        'counter_2_text',
        'counter_3_text',
        'counter_4_text',
        'counter_1_value',
        'counter_2_value',
        'counter_3_value',
        'counter_4_value',
        'counter_1_icon',
        'counter_2_icon',
        'counter_3_icon',
        'counter_4_icon',
        'community',
        'community_counter_1_text',
        'community_counter_2_text',
        'community_counter_3_text',
        'community_counter_4_text',
        'community_counter_1_value',
        'community_counter_2_value',
        'community_counter_3_value',
        'community_counter_4_value',
        'honor_text',
        'contact_us_text',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $thumbnailWidth  = 50;
        $thumbnailHeight = 50;

        $thumbnailPreviewWidth  = 120;
        $thumbnailPreviewHeight = 120;

        $this->addMediaConversion('thumbnail')
            ->width($thumbnailWidth)
            ->height($thumbnailHeight)
            ->fit('crop', $thumbnailWidth, $thumbnailHeight);
        $this->addMediaConversion('preview_thumbnail')
            ->width($thumbnailPreviewWidth)
            ->height($thumbnailPreviewHeight)
            ->fit('crop', $thumbnailPreviewWidth, $thumbnailPreviewHeight);
    }

    public function getLogoAttribute()
    {
        return $this->getMedia('setting_logo')->map(function ($item) {
            $media                      = $item->toArray();
            $media['url']               = $item->getUrl();
            $media['thumbnail']         = $item->getUrl('thumbnail');
            $media['preview_thumbnail'] = $item->getUrl('preview_thumbnail');

            return $media;
        });
    }

    public function getHomeAboutPic1Attribute()
    {
        return $this->getMedia('setting_home_about_pic_1')->map(function ($item) {
            $media                      = $item->toArray();
            $media['url']               = $item->getUrl();
            $media['thumbnail']         = $item->getUrl('thumbnail');
            $media['preview_thumbnail'] = $item->getUrl('preview_thumbnail');

            return $media;
        });
    }

    public function getHomeAboutPic2Attribute()
    {
        return $this->getMedia('setting_home_about_pic_2')->map(function ($item) {
            $media                      = $item->toArray();
            $media['url']               = $item->getUrl();
            $media['thumbnail']         = $item->getUrl('thumbnail');
            $media['preview_thumbnail'] = $item->getUrl('preview_thumbnail');

            return $media;
        });
    }

    public function getHomeAdvAttribute()
    {
        return $this->getMedia('setting_home_adv')->map(function ($item) {
            $media                      = $item->toArray();
            $media['url']               = $item->getUrl();
            $media['thumbnail']         = $item->getUrl('thumbnail');
            $media['preview_thumbnail'] = $item->getUrl('preview_thumbnail');

            return $media;
        });
    }

    public function getHonorImgAttribute()
    {
        return $this->getMedia('setting_honor_img')->map(function ($item) {
            $media                      = $item->toArray();
            $media['url']               = $item->getUrl();
            $media['thumbnail']         = $item->getUrl('thumbnail');
            $media['preview_thumbnail'] = $item->getUrl('preview_thumbnail');

            return $media;
        });
    }

    public function getCreatedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    }

    public function getUpdatedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    }

    public function getDeletedAtAttribute($value)
    {
        return $value ? Carbon::createFromFormat('Y-m-d H:i:s', $value)->format(config('project.datetime_format')) : null;
    }
}