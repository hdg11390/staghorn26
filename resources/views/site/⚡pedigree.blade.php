<?php

use App\Models\Dog;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::pedigree')]
class extends Component {
    public Dog $dog;

    public function mount(Dog $dog): void
    {
        $this->dog = $dog->load(['mped', 'fped']);
    }
};
?>

<div class="w-7xl mx-auto mt-8">
    <div class="flex font-times">
        <div class="w-sm border-1 border-black py-2">
            <img src="{{ asset('images/weblogo.png') }}" alt="logo">
        </div>
        <div class="w-4xl border-t border-r border-b border-black py-2">
            <h1 class="text-3xl pl-15 pt-2 font-semibold">Pedigree of: {{ $dog->regName }}</h1>

            <div class="flex ">
                <div class="w-1/2 ml-8 mt-4">
                    <p>Call Name: <span class="font-semibold">{{ $dog->callName }}</span></p>
                    <p>Date of Birth: <span class="font-semibold"> {{ $dog->birthday->format(' F d, Y ') }}</span></p>
                </div>

                <div class="w-1/2 ml-2 mt-4">
                    <p>Colour: <span class="font-semibold">{{ $dog->colour }}</span></p>
                    <p>Sex: <span class="font-semibold">{{ $dog->sex }}</span></p>
                </div>

            </div>

        </div>

    </div>

    <div class="grid grid-cols-4 font-lato text-xs min-h-96 text-center">

        <div class=" grid grid-rows-8">
            <div class="row-span-8 border-l border-r border-b border-black flex items-center justify-center
            text-center">

                <p class="items-center justify-center">{{ $dog->mped?->regName ?? 'Sire Unknown'}}</p>

            </div>
        </div>

        <div class=" grid grid-rows-8">
            <div class="row-span-4 border-r border-b border-black flex items-center justify-center overflow-x-auto">
                {{ $dog->mped?->sire ?? 'Sire Father Unknown'}}
            </div>
            <div class="row-span-4 border-r border-b border-black flex items-center justify-center overflow-x-auto">
                {{ $dog->mped?->dame ?? 'Sire Mother Unknown'}}
            </div>
        </div>

        <div class="grid grid-rows-8">
            <div class="row-span-2  border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->sFather ?? 'Sire Grandfather Unknown'}}
            </div>
            <div class="row-span-2 border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->sMother ?? 'Sire Grandmother Unknown'}}
            </div>
            <div class="row-span-2  border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->dFather ?? 'Dame Grandfather Unknown'}}
            </div>
            <div class="row-span-2 border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->dMother ?? 'Dame Grandfather Unknown'}}
            </div>
        </div>

        <div class="grid grid-rows-8 ">
            <div class="border-r border-b border-black flex items-center justify-center ">
                {{ $dog->mped?->sfFather ?? 'Sire  Great Grandfather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center ">
                {{ $dog->mped?->sfMother ?? 'Sire Grandfather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center ">
                {{ $dog->mped?->smFather ?? 'Sire  Great Grandfather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->smMother ?? 'Sire Grandfather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->dfFather ?? 'Sire  Great Grandfather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->dfMother ?? 'Sire Grandfather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->dmFather ?? 'Sire  Great Grandfather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->mped?->smMother ?? 'Sire Grandfather Unknown'}}
            </div>

        </div>
    </div>
    <div class="grid grid-cols-4 font-lato text-sm bg-black text-staghorn-50 text-center py-2 italic uppercase">
        <p class="border-l border-black">PARENTS</p>
        <p>Grand Parents</p>
        <p>Great Grand Parents</p>
        <p class="border-r border-black">Great Great Grand Parent</p>
    </div>
    <div class="grid grid-cols-4 font-lato text-xs min-h-96 text-center">

        <div class=" grid grid-rows-8">
            <div class="row-span-8 border-l border-r border-b border-black flex items-center justify-center
            text-center">
                <p class="items-center justify-center">{{ $dog->fped?->regName ?? 'Sire Unknown'}}</p>
            </div>
        </div>

        <div class=" grid grid-rows-8">
            <div class="row-span-4 border-r border-b border-black flex items-center justify-center overflow-x-auto">
                {{ $dog->fped?->sire ?? 'Sire Father Unknown'}}
            </div>
            <div class="row-span-4 border-r border-b border-black flex items-center justify-center overflow-x-auto">
                {{ $dog->fped?->dame ?? 'Sire Mother Unknown'}}
            </div>
        </div>

        <div class="grid grid-rows-8">
            <div class="row-span-2  border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->sFather ?? 'sFather Unknown'}}
            </div>
            <div class="row-span-2 border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->sMother ?? 'sMother Unknown'}}
            </div>
            <div class="row-span-2  border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->dFather ?? 'dFather Unknown'}}
            </div>
            <div class="row-span-2 border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->dMother ?? 'dMother Unknown'}}
            </div>
        </div>

        <div class="grid grid-rows-8 ">
            <div class="border-r border-b border-black flex items-center justify-center ">
                {{ $dog->fped?->sfFather ?? 'sfFather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center ">
                {{ $dog->fped?->sfMother ?? 'sfMother Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center ">
                {{ $dog->fped?->smFather ?? 'smFather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->smMother ?? 'smMother Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->dfFather ?? 'dfFather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->dfMother ?? 'dfMother Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->dmFather ?? 'dmFather Unknown'}}
            </div>
            <div class="border-r border-b border-black flex items-center justify-center">
                {{ $dog->fped?->smMother ?? 'smMother Unknown'}}
            </div>

        </div>
    </div>
    <p class="text-red-700 text-sm italic text-center p-4">"This pedigree is certified true and correct to the best of
        my knowledge"</p>
</div>
