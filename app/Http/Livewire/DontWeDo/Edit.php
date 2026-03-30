<?php

namespace App\Http\Livewire\DontWeDo;

use App\Models\DontWeDo;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public DontWeDo $dontWeDo;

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
                ->update(['model_id' => $this->dontWeDo->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(DontWeDo $dontWeDo)
    {
        $this->dontWeDo         = $dontWeDo;
        $this->mediaCollections = [

            'dont_we_do_icon' => $dontWeDo->icon,
        ];
    }

    public function render()
    {
        return view('livewire.dont-we-do.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->dontWeDo->save();
        $this->syncMedia();

        return redirect()->route('admin.dont-we-dos.index');
    }

    protected function rules(): array
    {
        return [
            'dontWeDo.title' => [
                'string',
                'required',
            ],
            'mediaCollections.dont_we_do_icon' => [
                'array',
                'required',
            ],
            'mediaCollections.dont_we_do_icon.*.id' => [
                'integer',
                'exists:media,id',
            ],
        ];
    }
}
