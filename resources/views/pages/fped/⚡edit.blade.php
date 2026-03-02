<?php

use App\Models\Fped;
use Livewire\Attributes\Validate;
use Livewire\Component;

new class extends Component {
    public Fped $fped;

    #[Validate('required', as: 'Call Name')]
    public $callName = '';

    #[Validate('required', as: 'Registered Name')]
    public $regName = '';

    #[Validate('required', as: 'Sire')]
    public $sire = '';

    #[Validate('required', as: 'Dame')]
    public $dame = '';

    public $sFather = '';

    public $sMother = '';

    public $dFather = '';

    public $dMother = '';

    public $sfFather = '';

    public $sfMother = '';

    public $smFather = '';

    public $smMother = '';

    public $dfFather = '';

    public $dfMother = '';

    public $dmFather = '';

    public $dmMother = '';

    public $is_active = 0;

    public function mount(Fped $fped): void
    {
        $this->fped = $fped;

        $this->callName = $fped->callName;
        $this->regName = $fped->regName;
        $this->sire = $fped->sire;
        $this->dame = $fped->dame;
        $this->sFather = $fped->sFather;
        $this->sMother = $fped->sMother;
        $this->dFather = $fped->dFather;
        $this->dMother = $fped->dMother;
        $this->sfFather = $fped->sfFather;
        $this->sfMother = $fped->sfMother;
        $this->smFather = $fped->smFather;
        $this->smMother = $fped->smMother;
        $this->dfFather = $fped->dfFather;
        $this->dfMother = $fped->dfMother;
        $this->dmFather = $fped->dmFather;
        $this->dmMother = $fped->dmMother;
        $this->is_active = $fped->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate();

        $this->fped->update([

            'sFather' => $this->sFather,
            'sMother' => $this->sMother,
            'dFather' => $this->dFather,
            'dMother' => $this->dMother,
            'sfFather' => $this->sfFather,
            'sfMother' => $this->sfMother,
            'smFather' => $this->smFather,
            'smMother' => $this->smMother,
            'dfFather' => $this->dfFather,
            'dfMother' => $this->dfMother,
            'dmFather' => $this->dmFather,
            'dmMother' => $this->dmMother,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Pedigree successfully updated.');

        $this->redirectRoute('fped.index', navigate: true);
    }
};
?>
<div class="">

    <div class="py-2">
        <div class="w-4/5 mx-auto">
            <form wire:submit="save">
                <div class="grid grid-cols-2 gap-4 ">
                    <div class="pb-2">
                        <x-frm.label name="Call Name"/>
                        <x-frm.input name="callName" wire:model.live="callName"/>

                        <div class="flex items-center py-2  justify-items-start">
                            <x-frm.label name="Is Active" for="is_active"/>
                            <input wire:model="is_active" type="checkbox" name="is_active"/>
                        </div>
                    </div>
                </div>

                <div class="grid grid-flow-col  grid-rows-8 border  border-staghorn-700 bg-staghorn-100 shadow-lg
                rounded-md">

                    <div class="flex items-center justify-center col-start-1 row-span-2 row-start-4 ">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="reg Name"/>
                            <x-frm.input name="regName" wire:model.live="regName"/>
                        </div>
                    </div>


                    <div class="flex items-center justify-center col-start-2 row-span-4 border-l border-staghorn-700 ">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Sire"/>
                            <x-frm.input wire:model="sire" type="text" name="sire"/>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-center col-start-2 row-span-4 row-start-5 border-t border-l  border-staghorn-700">

                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame"/>
                            <x-frm.input wire:model="dame" type="text" name="dame"/>
                        </div>

                    </div>

                    <div
                        class="flex items-center justify-center col-start-3 row-span-2 border-l border-x border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Sire's Father"/>
                            <x-frm.input wire:model="sFather" type="text" name="sFather"/>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-center col-start-3 row-span-2 row-start-3 border border-l border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Sire's Mother"/>
                            <x-frm.input wire:model="sMother" type="text" name="sMother"/>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-center col-start-3 row-span-2 row-start-5 border-l border-x border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame's Father"/>
                            <x-frm.input wire:model="dFather" type="text" name="dFather"/>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-center col-start-3 row-span-2 row-start-5 border-l border-x border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame's Father"/>
                            <x-frm.input wire:model="dFather" type="text" name="dFather"/>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-center col-start-3 row-span-2 row-start-7 border-t border-x border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame's Mother"/>
                            <x-frm.input wire:model="dMother" type="text" name="dMother"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 border-b border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Sire's Grandfather (F)"/>
                            <x-frm.input wire:model="sfFather" type="text" name="sfFather"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 border-b border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Sire's Grandmother (F)"/>
                            <x-frm.input wire:model="sfMother" type="text" name="sfMother"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 border-b border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Sire's Grandfather (M)"/>
                            <x-frm.input wire:model="smFather" type="text" name="smFather"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 border-b border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Sire's Grandmother (M)"/>
                            <x-frm.input wire:model="smMother" type="text" name="smMother"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 border-b border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame's Grandfather (F)"/>
                            <x-frm.input wire:model="dfFather" type="text" name="dfFather"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 border-b border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame's Grandmother (F)"/>
                            <x-frm.input wire:model="dfMother" type="text" name="dfMother"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 border-b border-staghorn-700">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame's Grandfather (M)"/>
                            <x-frm.input wire:model="dmFather" type="text" name="dmFather"/>
                        </div>
                    </div>

                    <div class="flex items-center justify-center h-24 col-start-4 ">
                        <div class="flex-col items-center justify-center w-full px-2">
                            <x-frm.label name="Dame's Grandmother (M)"/>
                            <x-frm.input wire:model="dmMother" type="text" name="dmMother"/>
                        </div>
                    </div>

                </div>

                <x-frm.button type="submit" class="mt-4">Update Female Pedigree
                    <span wire:loading>
                       <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </span>
                </x-frm.button>
            </form>
        </div>
    </div>
</div>
