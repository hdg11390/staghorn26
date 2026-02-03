<?php

use App\Models\Dog;
use App\Models\Img;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::main')]
#[Title('Our Dog')]
class extends Component {
    public Dog $dog;


    public function mount(Dog $dog): void
    {
        $this->dog = $dog->load(['mped', 'fped']);
    }

    public function with(): array
    {
        return [
            'mainImage' => Img::query()
                ->where('callname', $this->dog->callName)
                ->where('img_pos', 1)
                ->orderBy('img_pos')
                ->first(),
            'galleryImages' => Img::query()
                ->where('callname', $this->dog->callName)
                ->where('img_pos', '>', 1)
                ->orderBy('img_pos')
                ->get(),
        ];
    }

};
?>

<div class="py-6 bg-white">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white sm:rounded-lg">
            @if ($mainImage)
                <figure>
                    <img class="mx-auto rounded-lg shadow-lg" src="{{ asset( 'images/' . $mainImage->pics) }}"
                         alt="{{ $dog->callName }}">
                    <figcaption>
                        <p class="text-xs text-center text-gray-400 ">Photo by {{ $mainImage->img_by }}</p>
                    </figcaption>
                </figure>
            @endif

            <div class="max-w-6xl mx-auto">
                <h1 class="mt-8 mb-2 text-xl font-bold text-center">{{ $dog->regName }} (a.k.a {{ $dog->callName }}
                    ) </h1>
                <p class="leading-relaxed text-center font-semibold">
                    ({{ $dog->mped->regName ?? 'Information Unavailable' }} X {{ $dog->fped->regName ?? 'Information Unavailable' }})
                </p>
                <p class="mb-3 leading-relaxed text-center font-semibold">
                    D.O.B. {{ $dog->birthday->format('F j, Y ') }}</p>
                <div class="mx-10 mb-3 leading-relaxed text-center font-semibold ">{!! $dog->clearances !!}</div>
                <hr>
                <div class="max-w-6xl px-4 pt-4 mx-auto mb-3 prose-lg prose-p lg:px-16">
                    {!! $dog->blurb !!}
                </div>

                <div class="max-w-6xl px-4 pt-4 mx-auto mb-3 font-semibold prose-lg text-center prose-p">
                    <a href="{{ route('pedigree', $dog) }}">
                        <button
                            class="inline-flex items-center px-2 py-1 mb-3 text-sm font-semibold text-center text-white transition duration-150 ease-in-out border border-transparent rounded-md bg-staghorn-400 hover:bg-staghorn-500 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25">
                            View {{ $dog->callName }}'s Pedigree
                        </button>
                    </a>
                </div>
                <hr>

                <div class="flex flex-wrap items-center justify-center max-w-5xl m-4 mx-auto md:flex-row">
                    @foreach ($galleryImages as $img)
                        <figure class="px-4 pt-4 ">
                            <img class="rounded-lg shadow-lg " src="{{ asset( 'images/' . $img->pics) }}" alt="">
                            <figcaption>
                                <p class="text-xs text-center text-gray-400 ">Photo by {{ $img->img_by }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
