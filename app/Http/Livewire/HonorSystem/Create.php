<?php

namespace App\Http\Livewire\HonorSystem;

use App\Models\HonorSystem;
use Livewire\Component;

class Create extends Component
{
    public HonorSystem $honorSystem;

    public function mount(HonorSystem $honorSystem)
    {
        $this->honorSystem = $honorSystem;
    }

    public function render()
    {
        return view('livewire.honor-system.create');
    }

    public function submit()
    {
        $this->validate();

        $this->honorSystem->save();

        return redirect()->route('admin.honor-systems.index');
    }

    protected function rules(): array
    {
        return [
            'honorSystem.title' => [
                'string',
                'required',
            ],
            'honorSystem.description' => [
                'string',
                'nullable',
            ],
        ];
    }
}
