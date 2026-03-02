<?php

use App\Models\Booksread;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Title('Books Read')]
class extends Component
{
    public Booksread $book;

    #[Validate('required|min:3|max:255')]
    public string $title = '';

    #[Validate('required|min:3|max:255')]
    public string $author = '';

    #[Validate('required|min:3|max:255')]
    public string $publisher = '';

    #[Validate('required|date')]
    public $publish = '';

    #[Validate('required|numeric|min:0')]
    public $pages = 0;

    public string $media = '';

    #[Validate('date')]
    public $start_date = '';

    #[Validate('date')]
    public $finish_date = '';

    #[Validate('nullable')]
    public string $series = '';

    #[Validate('nullable')]
    public string $goodreads = '';

    public function mount(Booksread $book): void
    {
        $this->book = $book;
        $this->title = $book->title;
        $this->author = $book->author;
        $this->publish = $book->publish?->format('Y-m-d');
        $this->publisher = $book->publisher;
        $this->pages = $book->pages;
        $this->media = $book->media ?? '';
        $this->start_date = $book->start_date?->format('Y-m-d');
        $this->finish_date = $book->finish_date?->format('Y-m-d');
        $this->series = $book->series ?? '';
        $this->goodreads = $book->goodreads ?? '';
    }

    public function save(): void
    {
        $this->validate();

        $this->book->update([
            'title' => $this->title,
            'author' => $this->author,
            'publish' => $this->publish,
            'pages' => $this->pages,
            'media' => $this->media,
            'publisher' => $this->publisher,
            'start_date' => $this->start_date,
            'finish_date' => $this->finish_date,
            'series' => $this->series,
            'goodreads' => $this->goodreads,
        ]);

        session()->flash('success', 'Book updated successfully!');

        $this->redirect(route('books.index'), navigate: true);
    }

    public function cancel(): void
    {
        $this->redirect(route('books.index'), navigate: true);
    }
};
?>

<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 ">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Books Read</h1>
        <p class="mt-1 text-sm text-gray-600">Edit book details</p>
    </div>

    <div class="max-w-3xl mx-auto bg-zinc-50 border border-staghorn-800 rounded-xl shadow-lg shadow-staghorn-800 mt-12">
        <div class="m-10 space-y-4 font-merri">
            <div class="flex space-x-4">
                <div class="w-2/3">
                    <x-frm.label name="title"/>
                    <x-frm.input name="title"/>
                </div>
                <div class="w-1/3">
                    <x-frm.label name="author"/>
                    <x-frm.input name="author"/>
                </div>
            </div>

            <div class="flex space-x-4">
                <div class="w-1/3">
                    <x-frm.label name="publish"/>
                    <x-frm.date name="publish" />
                </div>
                <div class="w-1/3 text-center">
                    <x-frm.label name="pages"/>
                    <x-frm.input name="pages" class="text-right"/>
                </div>
                <div class="w-1/3">
                    <x-frm.label name="media"/>
                    <x-frm.input name="media" class="text-center"/>
                </div>
            </div>
            <div class="w-2/3">
                <x-frm.label name="publisher"/>
                <x-frm.input name="publisher" />
            </div>
            <div class="flex space-x-6">
                <div class="w-1/2">
                    <x-frm.label name="start_date"/>
                    <x-frm.date name="start_date"/>
                </div>
                <div class="w-1/2">
                    <x-frm.label name="finish_date"/>
                    <x-frm.date name="finish_date"/>
                </div>
            </div>
            <div>
                <x-frm.label name="Series"/>
                <x-frm.input name="series"/>
            </div>
            <div>
                <x-frm.label name="Goodreads"/>
                <x-frm.input name="goodreads"/>
            </div>

            <div class="flex justify-end pt-4 gap-4">
                <x-frm.button  wire:click="cancel" class="bg-zinc-400 hover:bg-zinc-500">
                    Cancel
                </x-frm.button>
                <x-frm.button wire:click="save">
                    Update Book
                </x-frm.button>
            </div>

        </div>

    </div>
</div>
