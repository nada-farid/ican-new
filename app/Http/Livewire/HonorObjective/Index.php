<?php

namespace App\Http\Livewire\HonorObjective;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\HonorObjective;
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
        $this->orderable         = (new HonorObjective())->orderable;
    }

    public function render()
    {
        $query = HonorObjective::advancedFilter([
            's'               => $this->search ?: null,
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        $honorObjectives = $query->paginate($this->perPage);

        return view('livewire.honor-objective.index', compact('honorObjectives', 'query'));
    }

    public function deleteSelected()
    {
        abort_if(Gate::denies('honor_objective_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        HonorObjective::whereIn('id', $this->selected)->delete();

        $this->resetSelected();
    }

    public function delete(HonorObjective $honorObjective)
    {
        abort_if(Gate::denies('honor_objective_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $honorObjective->delete();
    }
}
