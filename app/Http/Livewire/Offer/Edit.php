<?php

namespace App\Http\Livewire\Offer;

use App\Models\Offer;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Offer $offer;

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
                ->update(['model_id' => $this->offer->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Offer $offer)
    {
        $this->offer            = $offer;
        $this->mediaCollections = [

            'offer_icon' => $offer->icon,
        ];
    }

    public function render()
    {
        return view('livewire.offer.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->offer->save();
        $this->syncMedia();

        return redirect()->route('admin.offers.index');
    }

    protected function rules(): array
    {
        return [
            'offer.title' => [
                'string',
                'required',
            ],
            'offer.description' => [
                'string',
                'nullable',
            ],
            'mediaCollections.offer_icon' => [
                'array',
                'nullable',
            ],
            'mediaCollections.offer_icon.*.id' => [
                'integer',
                'exists:media,id',
            ],
        ];
    }
}
