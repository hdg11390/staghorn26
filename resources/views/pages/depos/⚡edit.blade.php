<?php

use App\Models\Depos;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component
{
    public Depos $depos;

    #[Validate('required|min:3|max:255')]
    public string $name = '';

    #[Validate('required|date')]
    public $date = '';

    #[Validate('required|numeric|min:0')]
    public $amount = 0;

    #[Validate('nullable|array')]
    public array $colour = [];

    #[Validate('nullable')]
    public $sex = '';

    #[Validate('nullable')]
    public string $status = 'A';

    #[Validate('nullable|string')]
    public string $comments = '';

    public function mount(Depos $depos)
    {
        $this->depos = $depos;
        $this->name = $depos->name;
        $this->date = $depos->date->format('Y-m-d');
        $this->amount = $depos->amount;
        $this->colour = $depos->colours ?? [];
        $this->sex = $depos->sex;
        $this->status = $depos->status;
        $this->comments = $depos->comments ?? '';
    }

    public function save()
    {
        $this->validate();

        $this->depos->update([
            'name' => $this->name,
            'date' => $this->date,
            'amount' => $this->amount,
            'colours' => $this->colour,
            'sex' => $this->sex,
            'status' => $this->status,
            'comments' => $this->comments,
        ]);

        session()->flash('success', 'Deposit updated successfully!');

        $this->redirect(route('depos.index'), navigate: true);
    }
};
?>
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Deposits</h1>
        <p class="mt-1 text-sm text-gray-600">Edit puppy deposit for {{ $name }}</p>
    </div>

    <div class="max-w-3xl mx-auto  bg-zinc-50 border border-staghorn-800 rounded-xl shadow-lg shadow-staghorn-800
    mt-12">
        <div class="m-10 space-y-4 font-merri">
            <div class="flex space-x-4">
                <div class="w-2/3">
                    <x-frm.label name="name"/>
                    <x-frm.input name="name"/>
                </div>
                <div class="w-1/3">
                    <x-frm.label name="date"/>
                    <x-frm.date name="date"/>
                </div>
            </div>
            <div class="flex space-x-4">
                <div class="w-1/2">
                    <x-frm.label name="amount"/>
                    <x-frm.input name="amount"/>
                </div>
            </div>

            <div class="flex space-x-4">
                <div class="w-1/3">
                    <x-frm.label name="Colours" label="Colours"/>
                    <x-frm.multi-select name="colours">
                        <option value="B">Black</option>
                        <option value="Y">Yellow</option>
                        <option value="C">Chocolate</option>
                    </x-frm.multi-select>

                </div>
                <div class="w-1/3 text-center">
                    <x-frm.label name="Sex" label="Sex"/>
                    <div class="flex flex-col gap-2 mt-2 items-center">
                        <div class="flex flex-col items-start gap-2">
                            <x-frm.radio name="sex" value="male" label="Male"/>
                            <x-frm.radio name="sex" value="female" label="Female"/>
                            <x-frm.radio name="sex" value="either" label="Either"/>
                        </div>
                    </div>
                </div>
                <div class="w-1/3">
                    <x-frm.label name="Status" label="Status"/>
                    <x-frm.select name="status">
                        <option value="A">Active</option>
                        <option value="C">Complete</option>
                        <option value="R">Returned</option>
                    </x-frm.select>

                </div>
            </div>
            <div>
                <x-frm.label name="Notes" label="Notes"/>
                <x-frm.textarea name="comments"/>
            </div>

            <div class="flex justify-end gap-4 pt-4">
                <x-frm.button variant="secondary" href="{{ route('depos.index') }}" wire:navigate>
                    Cancel
                </x-frm.button>
                <x-frm.button wire:click="save">
                    Update Deposit
                </x-frm.button>
            </div>

        </div>

    </div>
</div>
