<?php

namespace App\Http\Livewire\Comment;

use App\Models\Comment;
use App\Models\Story;
use App\Models\User;
use Livewire\Component;

class Create extends Component
{
    public Comment $comment;

    public array $listsForFields = [];

    public function mount(Comment $comment)
    {
        $this->comment = $comment;
        $this->initListsForFields();
    }

    public function render()
    {
        return view('livewire.comment.create');
    }

    public function submit()
    {
        $this->validate();

        $this->comment->save();

        return redirect()->route('admin.comments.index');
    }

    protected function rules(): array
    {
        return [
            'comment.user_id' => [
                'integer',
                'exists:users,id',
                'required',
            ],
            'comment.story_id' => [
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
