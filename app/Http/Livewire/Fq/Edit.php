<?php

namespace App\Http\Livewire\Fq;

use App\Models\Fq;
use Livewire\Component;

class Edit extends Component
{
    public Fq $fq;

    public function mount(Fq $fq)
    {
        $this->fq = $fq;
    }

    public function render()
    {
        return view('livewire.fq.edit');
    }

    public function submit()
    {
        $this->validate();

        $this->fq->save();

        return redirect()->route('admin.fqs.index');
    }

    protected function rules(): array
    {
        return [
            'fq.question' => [
                'string',
                'nullable',
            ],
            'fq.answer' => [
                'string',
                'required',
            ],
        ];
    }
}
