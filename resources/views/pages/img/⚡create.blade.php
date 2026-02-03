<?php

use App\Models\Img;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {

    #[Validate('required|min:3|max:255')]
    public string $callName = '';

    #[Validate('required')]
    public int $img_pos;

    #[Validate('required')]
    public string $pics = '';

    #[Validate('nullable')]
    public string $img_by = 'H. de Groot';

    public function save()
    {
        $this->validate();

        $img = new Img();
        $img->callName = $this->callName;
        $img->img_pos = $this->img_pos;
        $img->pics = $this->pics;
        $img->img_by = $this->img_by;

        $img->save();

        session()->flash('success','Image created successfully!');

        $this->redirect(route('img.index'), navigate: true);

    }


};
?>
<div>
    <div class="ml-8">
        <flux:heading size="lg">Add Image</flux:heading>
        <flux:text class="mt-2">Add image to database to display in dogs pages</flux:text>
    </div>
    <div class="max-w-4xl mx-auto border border-staghorn-800 rounded-xl shadow-lg shadow-staghorn-800 mt-12">
        <div class="m-10 space-y-4 font-merri">
            <flux:input wire:model="callName" label="Call Name"/>
            <flux:input wire:model="img_pos" label="Image Position"/>
            <flux:input wire:model="pics" label="Image Location"/>
            <flux:input wire:model="img_by" label="Photo By"/>
            <button wire:click="save"
                    class="px-6 py-2 rounded-md bg-staghorn-700 text-white hover:bg-staghorn-500 focus:outline-none focus:ring-2
        focus:ring-staghorn-500 focus:ring-offset-2">
                Save
            </button>
        </div>
    </div>
</div>
