<?php

use App\Models\Img;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    public Img $img;

    #[Validate('required|min:3|max:255')]
    public string $callName = '';

    #[Validate('required')]
    public int $img_pos;

    #[Validate('required')]
    public string $pics = '';

    #[Validate('nullable')]
    public string $img_by = '';

    public function mount(Img $img)
    {
        $this->img = $img;
        $this->callName = $img->callName;
        $this->img_pos = $img->img_pos;
        $this->pics = $img->pics;
        $this->img_by = $img->img_by ?? 'H. de Groot';
    }

    public function save()
    {
        $this->validate();

        $this->img->update([
            'callName' => $this->callName,
            'img_pos' => $this->img_pos,
            'pics' => $this->pics,
            'img_by' => $this->img_by,
        ]);

        session()->flash('success', 'Image updated successfully!');

        $this->redirect(route('img.index'), navigate: true);
    }
};
?>
<div>
    <div class="ml-8">
        <flux:heading size="lg">Edit Image</flux:heading>
        <flux:text class="mt-2">Update image details for {{ $callName }}</flux:text>
    </div>
    <div class="max-w-4xl mx-auto border border-staghorn-800 rounded-xl shadow-lg shadow-staghorn-800 mt-12">
        <div class="m-10 space-y-4 font-merri">
            <flux:input wire:model="callName" label="Call Name"/>
            <flux:input wire:model="img_pos" label="Image Position"/>
            <flux:input wire:model="pics" label="Image Location"/>
            <flux:input wire:model="img_by" label="Photo By"/>
            <div class="flex gap-2">
                <button wire:click="save"
                        class="px-6 py-2 rounded-md bg-staghorn-700 text-white hover:bg-staghorn-500 focus:outline-none focus:ring-2
            focus:ring-staghorn-500 focus:ring-offset-2">
                    Update
                </button>
                <a href="{{ route('img.index') }}" wire:navigate
                   class="px-6 py-2 rounded-md bg-gray-200 text-gray-700 hover:bg-gray-300 focus:outline-none focus:ring-2
            focus:ring-gray-400 focus:ring-offset-2">
                    Cancel
                </a>
            </div>
        </div>
    </div>
</div>
