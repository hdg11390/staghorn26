<?php

use App\Models\Img;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    public function deleteImage(int $id): void
    {
        $img = Img::findOrFail($id);
        $img->delete();

        session()->flash('success', 'Image deleted successfully!');
    }

    public function with(): array
    {
        return [
            'imgs' => Img::search($this->search)
                ->orderBy('callName')
                ->orderBy('img_pos')
                ->paginate(15),
        ];
    }
};
?>

<div class="max-w-7xl mx-auto">
    <div class="flex justify-between px-10 py-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Images</h1>
            <p class="mt-1 text-sm text-gray-600">Manage the dog images</p>
        </div>


        <div>
            <a href="{{ route('img.create') }}"
               class="inline-flex items-center px-4 py-2 bg-staghorn-600 border border-transparent rounded-md
               font-semibold
               text-xs text-white uppercase tracking-widest hover:bg-staghorn-700 active:bg-staghorn-900
               focus:outline-none
               focus:ring-2 focus:ring-staghorn-500 focus:ring-offset-2 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Image
            </a>
        </div>
        {{--        <button class="px-6 py-2 rounded-md bg-staghorn-700 text-white hover:bg-staghorn-500 focus:outline-none focus:ring-2--}}
        {{--        focus:ring-staghorn-500 focus:ring-offset-2">--}}
        {{--            <a href="{{ route('img.create') }}">Add Image</a>--}}
        {{--        </button>--}}
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4" wire:transition>
            <p class="text-sm text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex  items-center justify-end pr-4 mb-6">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search posts..."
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
                <th scope="col" class="px-6 py-3 font-semibold">
                    Img. Position
                </th>
                <th scope="col" class="px-6 py-3 font-semibold">
                    Img. Location
                </th>
                <th scope="col" class="px-6 py-3 font-semibold">
                    Image By
                </th>
                <th scope="col" class="px-6 py-3 font-semibold text-center">
                    Actions
                </th>

            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
            @forelse($imgs as $img)
                <tr wire:key="{{ $img->id }}" wire:transition class="hover:bg-staghorn-50 text-staghorn-900">

                    <td class="px-6 py-2">{{ $img->callName }}</td>
                    <td class="px-6 py-2">{{ $img->img_pos }}</td>
                    <td class="py-2">{{ $img->pics }}</td>
                    <td class="py-2">{{ $img->img_by }}</td>
                    <td class="py-2">
                        <div class="flex space-x-8 justify-center">
                            <a href="{{ route('img.edit', $img) }}" wire:navigate class="text-staghorn-600
                        hover:text-staghorn-900 font-semibold">
                                <x-icon.pencil-square
                                    class="texxt-staghorn-600 hover:text-staghorn-900 hover:font-bold"/>
                            </a>
                            <button
                                wire:click="deleteImage({{ $img->id }})"
                                wire:confirm="Are you sure you want to delete this post?"
                                class="text-red-600 hover:text-red-900"
                            >
                                <x-icon.trash/>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <span class="text-sm text-gray-500">No Images Found</span>
            @endforelse
            </tbody>
        </table>

    </div>
    <div class="w-7xl mx-auto mt-4 px-4 py-1 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t
                        bg-staghorn-50 shadow-xs rounded-lg border
    border-b-staghorn-700 sm:grid-cols-9 ">
        {{ $imgs->links('partials.pagination') }}
    </div>

    <x-icon.magnifying-glass class="w-6 h-6 text-staghorn-600"/>
</div>
