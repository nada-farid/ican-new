<?php

namespace App\Http\Livewire\Care;

use App\Models\Care;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Care $care;

    public array $mediaToRemove = [];

    public array $mediaCollections = [];

    public function addMedia($media): void
    {
        $this->mediaCollections[$media['collection_name']][] = $media;
    }

    public function removeMedia($media): void
    {
        $collection = collect($this->mediaCollections[$media['collection_name']]);

        $this->mediaCollections[$media['collection_name']] = $collection->reject(fn ($item) => $item['uuid'] === $media['uuid'])->toArray();

        $this->mediaToRemove[] = $media['uuid'];
    }

    public function getMediaCollection($name)
    {
        return $this->mediaCollections[$name];
    }

    protected function syncMedia(): void
    {
        collect($this->mediaCollections)->flatten(1)
            ->each(fn ($item) => Media::where('uuid', $item['uuid'])
                ->update(['model_id' => $this->care->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Care $care)
    {
        $this->care             = $care;
        $this->mediaCollections = [

            'care_icon' => $care->icon,
        ];
    }

    public function render()
    {
        return view('livewire.care.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->care->save();
        $this->syncMedia();

        return redirect()->route('admin.cares.index');
    }

    protected function rules(): array
    {
        return [
            'care.title' => [
                'string',
                'required',
            ],
            'care.description' => [
                'string',
                'required',
            ],
            'mediaCollections.care_icon' => [
                'array',
                'nullable',
            ],
            'mediaCollections.care_icon.*.id' => [
                'integer',
                'exists:media,id',
            ],
        ];
    }
}
