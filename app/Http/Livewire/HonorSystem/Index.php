<?php

namespace App\Http\Livewire\HonorSystem;

use App\Http\Livewire\WithConfirmation;
use App\Http\Livewire\WithSorting;
use App\Models\HonorSystem;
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
        $this->orderable         = (new HonorSystem())->orderable;
    }

    public function render()
    {
        $query = HonorSystem::advancedFilter([
            's'               => $this->search ?: null,
            'order_column'    => $this->sortBy,
            'order_direction' => $this->sortDirection,
        ]);

        $honorSystems = $query->paginate($this->perPage);

        return view('livewire.honor-system.index', compact('honorSystems', 'query'));
    }

    public function deleteSelected()
    {
        abort_if(Gate::denies('honor_system_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        HonorSystem::whereIn('id', $this->selected)->delete();

        $this->resetSelected();
    }

    public function delete(HonorSystem $honorSystem)
    {
        abort_if(Gate::denies('honor_system_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $honorSystem->delete();
    }
}
