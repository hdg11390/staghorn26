<?php

use App\Models\Booksread;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

new #[Title('Books Read')]
class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';

    public function deleteBook(int $id): void
    {
        $book = Booksread::findOrFail($id);
        $book->delete();

        session()->flash('success', 'Book deleted successfully!');
    }

    public function with(): array
    {
        $query = Booksread::query();

        if ($this->search) {
            $query->where('title', 'like', '%'.$this->search.'%')
                ->orWhere('author', 'like', '%'.$this->search.'%')
                ->orWhere('series', 'like', '%'.$this->search.'%');
        }


        return [
            'books' => $query->orderBy('id', 'desc')->paginate(15),
        ];
    }
}

?>

<div class="max-w-7xl mx-auto">
    <div class="flex justify-between px-10 py-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Books Read</h1>
            <p class="mt-1 text-sm text-gray-600">Keep a record of all the books read</p>
        </div>


        <div>
            <a href="{{ route('books.create') }}"
               class="inline-flex items-center px-4 py-2 bg-staghorn-600 border border-transparent rounded-md
               font-semibold
               text-xs text-white uppercase tracking-widest hover:bg-staghorn-700 active:bg-staghorn-900
               focus:outline-none
               focus:ring-2 focus:ring-staghorn-500 focus:ring-offset-2 transition ease-in-out duration-150"
               wire:navigate>
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Book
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
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search books..."
               class="w-48 px-3 pb-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500
               focus:ring-indigo-500 text-staghorn-900"/>
    </div>

    <div class="relative overflow-x-auto bg-staghorn-50 shadow-xs rounded-lg border
    border-b-staghorn-700 ">
        <table class="w-full text-sm text-left ">
            <thead>
            <tr class="bg-staghorn-100 text-staghorn-900 text-sm">
                <th scope="col" class="px-6 py-3 font-semibold">
                    Title
                </th>
                <th scope="col" class="px-6 py-3 font-semibold">
                    Author
                </th>
                <th scope="col" class="px-6 py-3 font-semibold">
                    Start Date
                </th>
                <th scope="col" class="px-6 py-3 font-semibold">
                    Finish Date
                </th>
                <th scope="col" class="px-6 py-3 font-semibold text-center">
                    Actions
                </th>
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
            @forelse($books as $book)
                <tr wire:key="{{ $book->id }}" wire:transition class="hover:bg-staghorn-50 text-staghorn-900">

                    <td class="px-6 py-2">{{ $book->title }}</td>
                    <td class="px-6 py-2">{{ $book->author }}</td>

                    <td class="px-6 py-2">{{ $book->start_date?->format('M d Y') }}</td>
                    <td class="px-6 py-2">{{ $book->finish_date?->format('M d Y') }}</td>


                    <td class="py-2">
                        <div class="flex space-x-8 justify-center">
                            <a href="{{ route('books.edit', $book) }}" wire:navigate class="text-staghorn-600
                        hover:text-staghorn-900 font-semibold">
                                <x-icons.pencil-square
                                    class="text-staghorn-600 hover:text-staghorn-900 hover:font-bold w-5 h-5"/>
                            </a>
                            <button
                                wire:click="deleteDeposit({{ $book->id }})"
                                wire:confirm="Are you sure you want to delete this deposit?"
                                class="text-red-600 hover:text-red-900"
                            >
                                <x-icons.trash class="w-5 h-5"/>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                        No Related Books Found
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>
    <div class="w-7xl mx-auto mt-4 px-4 py-1 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t
                        bg-staghorn-50 shadow-xs rounded-lg border
    border-b-staghorn-700 sm:grid-cols-9 ">
        {{ $books->links('partials.paginate') }}
    </div>

</div>
