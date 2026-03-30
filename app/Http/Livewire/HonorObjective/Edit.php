<?php

namespace App\Http\Livewire\HonorObjective;

use App\Models\HonorObjective;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public array $mediaToRemove = [];

    public array $mediaCollections = [];

    public HonorObjective $honorObjective;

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
                ->update(['model_id' => $this->honorObjective->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(HonorObjective $honorObjective)
    {
        $this->honorObjective   = $honorObjective;
        $this->mediaCollections = [

            'honor_objective_image' => $honorObjective->image,
        ];
    }

    public function render()
    {
        return view('livewire.honor-objective.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->honorObjective->save();
        $this->syncMedia();

        return redirect()->route('admin.honor-objectives.index');
    }

    protected function rules(): array
    {
        return [
            'honorObjective.title' => [
                'string',
                'required',
            ],
            'honorObjective.description' => [
                'string',
                'required',
            ],
            'mediaCollections.honor_objective_image' => [
                'array',
                'required',
            ],
            'mediaCollections.honor_objective_image.*.id' => [
                'integer',
                'exists:media,id',
            ],
        ];
    }
}
