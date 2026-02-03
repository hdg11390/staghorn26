<?php

use App\Models\Dog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::main')]
#[Title('Our Girls')]
class extends Component {
    public function with(): array
    {
        return [
            'dogs' => Dog::query()
                ->where('dogstat', 'A')
                ->where('sex', 'like', 'F%')
                ->orderBy('birthday')
                ->get(),
        ];
    }
};
?>

<div class="mx-auto max-w-7xl">
    <div class="bg-white ">
        <img src="{{ asset('images/girls.jpg') }}" class="px-12 pt-4" alt="">
        <p class="px-20 prose-xl prose-p text-staghorn-900">I'd like to introduce my current female Labs to you. Our
            girls are all well
            socialized, friendly, sound bitches, who love to take turns coming inside for a frolic, a snooze on the
            couch, an extra treat and lots of lovin's from us. Usually as they balance themselves on my lap in the
            lazy boy (girl) chair! I am very proud of their temperament, their kind ways and winning expressions.
            Most visitors to our home are impressed with their looks, brains and spirit.</p>
        <div class="p-6 bg-white border-b border-gray-200">
            <div class="container px-5 py-10 mx-auto ">
                <div class="flex flex-wrap justify-center -m-4 ">
                    @foreach ($dogs as $dog)
                        <div class="p-4 md:w-80" wire:key="dog-{{ $dog->id }}">
                            <div
                                class="h-full max-w-xs overflow-hidden border-2 border-gray-200/60 rounded-lg shadow-md
                                 shadow-staghorn-500 ">
                                <img class="object-cover object-center lg:h-48 w-80"
                                     src="{{ asset('images/' . $dog->pic) }}" alt="blog">
                                <div class="p-4">
                                    <h1 class="mb-3 font-semibold text-center text-gray-900 title-font
                                        h-14 font-merri">{{ $dog->regName }}</h1>
                                    <p class="mb-3 leading-relaxed text-center">
                                        D.O.B. {{ $dog->birthday->format('F j, Y ') }}</p>
                                    <div class="flex flex-wrap justify-center ">
                                        <a href="{{ route('dogg', $dog) }}">
                                            <button class="flex px-5 pt-1 mx-auto text-white border-0
                                                rounded bg-staghorn-400 focus:outline-none hover:bg-staghorn-500
                                                content-center pb-2">{{ $dog->callName }}'s Page
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
