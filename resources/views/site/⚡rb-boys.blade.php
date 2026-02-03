<?php

use App\Models\Dog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::main')]
#[Title('Rainbow Bridge Boys')]
class extends Component {
    public function with(): array
    {
        return [
            'dogs' => Dog::query()
                ->where('dogstat', 'RB')
                ->where('sex', 'like', 'M'.'%')
                ->orderBy('birthday')
                ->paginate(9),
        ];
    }
};
?>

<div class="mx-auto max-w-7xl">
    <div class="bg-white ">
        <p class="px-20 pt-8 text-4xl font-semibold text-center">Gone But Not Forgotten</p>

        <div class="py-4">
            <div
                class="w-1/2 mx-auto border-4 border-t border-gray-700 border-solid shadow-md shadow-staghorn-500">
            </div>
        </div>

        <div class="p-6 bg-white ">
            <div class="container px-5 py-4 mx-auto max-w-4xl">
                {{--                <div class="flex flex-wrap justify-center m-4 ">--}}
                @foreach ($dogs as $dog )

                    <div wire:key="{{ $dog->id }}" class="flex flex-row items-center justify-center border-b-2 pb-1
                    border-gray-200">


                        <div class="mx-1 max-w-180px rounded-md ">
                            <img src=" {{ asset('images/' . $dog->pic) }} " alt="" class="w-44
                               text-center">
                        </div>

                        <div class="self-center px-6 text-lg font-semibold text-gray-800  lg:basis-3/6">
                            <a href="{{ route('dogg', $dog) }}">
                                {{ $dog->regName }}
                            </a>>
                        </div>

                        <div
                            class="self-center px-6 text-lg font-semibold text-gray-800  lg:basis-2/6">
                            <a href="{{ route('pedigree', $dog) }}">
                                {{ $dog->callName }}'s pedigree
                                <a/>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="max-w-4xl pt-6 mx-auto">
                {{ $dogs->links() }}
            </div>
        </div>
    </div>
</div>
