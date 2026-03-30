<?php

namespace App\Http\Livewire\Like;

use App\Models\Like;
use App\Models\Story;
use App\Models\User;
use Livewire\Component;

class Create extends Component
{
    public Like $like;

    public array $listsForFields = [];

    public function mount(Like $like)
    {
        $this->like = $like;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.like.create');
    }

    public function submit()
    {
        $this->validate();

        $this->like->save();

        return redirect()->route('admin.likes.index');
    }

    protected function rules(): array
    {
        return [
            'like.user_id' => [
                'integer',
                'exists:users,id',
                'required',
            ],
            'like.story_id' => [
                'integer',
                'exists:stories,id',
                'required',
            ],
        ];
    }

    protected function initListsForFields(): void
    {
        $this->listsForFields['user']  = User::pluck('name', 'id')->toArray();
        $this->listsForFields['story'] = Story::pluck('title', 'id')->toArray();
    }
}
