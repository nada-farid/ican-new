<?php

namespace App\Http\Livewire\Story;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\Story;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithSorting, WithConfirmation;

    public int $perPage;

    public array $orderable;

    public string $search = '';

    public array $selected = [];

    public array $paginationOptions;

    protected $queryString = [
        'search' => [
            'except' => '',
        ],
        'sortBy' => [
            'except' => 'id',
        ],
        'sortDirection' => [
            'except' => 'desc',
        ],
    ];

    public function getSelectedCountProperty()
    {
        return count($this->selected);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function resetSelected()
    {
        $this->selected = [];
    }

    public function mount()
    {
        $this->sortBy            = 'id';
        $this->sortDirection     = 'desc';
        $this->perPage           = 25;
        $this->paginationOptions = config('project.pagination.options');
        $this->orderable         = (new Story())->orderable;
    }

    public function render()
    {
        $query = Story::with(['user', 'category'])->advancedFilter([
            's'               => $this->search ?: null,
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        $stories = $query->paginate($this->perPage);

        return view('livewire.story.index', compact('query', 'stories'));
    }

    public function deleteSelected()
    {
        abort_if(Gate::denies('story_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        Story::whereIn('id', $this->selected)->delete();

        $this->resetSelected();
    }

    public function delete(Story $story)
    {
        abort_if(Gate::denies('story_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $story->delete();
    }
}
