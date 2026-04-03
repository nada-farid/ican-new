<?php

namespace App\Http\Livewire\Story;

use App\Models\Category;
use App\Models\Story;
use App\Models\User;
use Livewire\Component;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Edit extends Component
{
    public Story $story;

    public array $mediaToRemove = [];

    public array $listsForFields = [];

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
                ->update(['model_id' => $this->story->id]));

        Media::whereIn('uuid', $this->mediaToRemove)->delete();
    }

    public function mount(Story $story)
    {
        $this->story = $story;
        $this->initListsForFields();
        $this->mediaCollections = [

            'story_image' => $story->image,

        ];
    }

    public function render()
    {
        return view('livewire.story.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->story->save();
        $this->syncMedia();

        return redirect()->route('admin.stories.index');
    }

    protected function rules(): array
    {
        return [
            'story.title' => [
                'string',
                'required',
            ],
            'story.description' => [
                'string',
                'required',
            ],
            'story.admin_reply' => [
                'string',
                'nullable',
            ],
            'mediaCollections.story_image' => [
                'array',
                'nullable',
            ],
            'mediaCollections.story_image.*.id' => [
                'integer',
                'exists:media,id',
            ],
            'story.user_id' => [
                'integer',
                'exists:users,id',
                'nullable',
            ],
            'story.category_id' => [
                'integer',
                'exists:categories,id',
                'nullable',
            ],
            'story.type' => [
                'required',
                'in:' . implode(',', array_keys($this->listsForFields['type'])),
            ],
            'story.featured' => [
                'boolean',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['user']     = User::pluck('name', 'id')->toArray();
        $this->listsForFields['category'] = Category::pluck('title', 'id')->toArray();
        $this->listsForFields['type']     = $this->story::TYPE_SELECT;
    }
}
