<?php

namespace App\Http\Livewire\Honor;

use App\Models\Honor;
use Livewire\Component;

class Create extends Component
{
    public Honor $honor;

    public function mount(Honor $honor)
    {
        $this->honor = $honor;
    }

    public function render()
    {
        return view('livewire.honor.create');
    }

    public function submit()
    {
        $this->validate();

        $this->honor->save();

        return redirect()->route('admin.honors.index');
    }

    protected function rules(): array
    {
        return [
            'honor.title' => [
                'string',
                'required',
            ],
        ];
    }
}
