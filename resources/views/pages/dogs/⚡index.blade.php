<?php

use App\Models\Dog;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function deleteDog(int $id): void
    {
        $dog = Dog::findOrFail($id);
        $dog->delete();

        session()->flash('success', 'Dog deleted successfully!');
    }

    public function with(): array
    {
        return [
            'dogs' => Dog::query()
                ->search($this->search)
                ->with(['mped', 'fped'])
                ->orderBy('callName')
                ->paginate(15),
        ];
    }
};
?>

<div class="max-w-7xl mx-auto">
    <div class="flex justify-between px-10 py-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-staghorn-800">Dogs</h1>
            <p class="mt-1 text-sm text-staghorn-700">Manage your dogs information</p>
        </div>


        <div>
            <a href="{{ route('dogs.create') }}"
               class="inline-flex items-center px-4 py-2 bg-staghorn-600 border border-transparent rounded-md
               font-semibold
               text-xs text-white uppercase tracking-widest hover:bg-staghorn-700 active:bg-staghorn-900
               focus:outline-none
               focus:ring-2 focus:ring-staghorn-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Dog
            </a>
        </div>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4" wire:transition>
            <p class="text-sm text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex  items-center justify-end pr-4 mb-6">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search dogs..."
               class="w-48 px-3 pb-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500
               focus:ring-indigo-500 text-staghorn-900"/>
    </div>

    <div class="relative overflow-x-auto bg-staghorn-50 shadow-xs rounded-lg border
    border-b-staghorn-700 ">
        <table class="w-full text-sm text-left ">
            <thead>
            <tr class="bg-staghorn-100 text-staghorn-900 text-sm">
                <th scope="col" class="px-6 py-3 font-semibold">
                    Call Name
                </th>
                <th scope="col" class="px-6 py-3 font-semibold text-center">
                    Reg Name
                </th>
                <th scope="col" class="px-6 py-3 font-semibold text-center">
                    Sire
                </th>
                <th scope="col" class="px-6 py-3 font-semibold text-center">
                    Dame
                </th>
                <th scope="col" class="px-6 py-3 font-semibold text-center">
                    Birthday
                </th>
                <th scope="col" class="px-6 py-3 font-semibold text-center">
                    Actions
                </th>
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
            @forelse($dogs as $dog)
                <tr wire:key="{{ $dog->id }}" wire:transition class="hover:bg-staghorn-50 text-staghorn-900">

                    <td class="px-6 py-2">{{ $dog->callName }}</td>
                    <td class="px-6 py-2">{{ $dog->regName }}</td>
                    <td class="py-2 text-center text-xs ">{{ $dog->mped->callName ?? 'Sire Unknown' }}</td>
                    <td class="px-6 py-2 text-center text-xs">{{ $dog->fped->callName ?? 'Dame Unknown' }}</td>
                    <td class="px-6 py-2 text-center">{{ $dog->birthday?->format('M d Y') }}</td>

                    <td class="py-2">
                        <div class="flex space-x-8 justify-center">
                            <a href="{{ route('pedigree', $dog) }}" wire:navigate class="text-staghorn-600
                        hover:text-staghorn-900 font-semibold">
                                <x-icon.academic-cap class="w-5 h-5"/>
                            </a>
                            <a href="{{ route('dogs.edit', $dog) }}" wire:navigate class="text-staghorn-600
                        hover:text-staghorn-900 font-semibold">
                                <x-icon.pencil-square
                                    class="text-staghorn-600 hover:text-staghorn-900 hover:font-bold w-5 h-5"/>
                            </a>
                            <button
                                wire:click="deleteDog({{ $dog->id }})"
                                wire:confirm="Are you sure you want to delete this dog?"
                                class="text-red-600 hover:text-red-900"
                            >
                                <x-icon.trash class="w-5 h-5"/>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                        No Dogs Found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>
    <div class="w-7xl mx-auto mt-4 px-4 py-1 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t
                        bg-staghorn-50 shadow-xs rounded-lg border
    border-b-staghorn-700 sm:grid-cols-9 ">
        {{ $dogs->links('partials.paginate') }}
    </div>

</div>
