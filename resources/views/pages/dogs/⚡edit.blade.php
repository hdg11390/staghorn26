<?php

use App\Models\Dog;
use App\Models\Fped;
use App\Models\Mped;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public Dog $dog;

    public string $callName = '';

    public string $regName = '';

    public string $slug = '';

    public ?int $mped_id = null;

    public ?int $fped_id = null;

    public string $clearances = '';

    public ?string $birthday = '';

    public string $pedigree = '';

    public string $pic = '';

    public string $wpage = '';

    public string $colour = '';

    public string $sex = '';

    public string $dogstat = '';

    public string $blurb = '';

    public function rules(): array
    {
        return [
            'callName' => ['required', 'min:3'],
            'regName' => ['required', Rule::unique('dogs', 'regName')->ignore($this->dog->id)],
            'slug' => ['nullable'],
            'mped_id' => ['nullable', 'exists:mpeds,id'],
            'fped_id' => ['nullable', 'exists:fpeds,id'],
            'clearances' => ['nullable'],
            'birthday' => ['required', 'date'],
            'pedigree' => ['nullable'],
            'pic' => ['nullable'],
            'wpage' => ['nullable'],
            'colour' => ['required', 'in:Black,Yellow,Chocolate'],
            'sex' => ['required', 'in:Male,Female'],
            'dogstat' => ['required', 'in:A,P,G,R,RB'],
            'blurb' => ['nullable'],
        ];
    }

    public function mount(Dog $dog): void
    {
        $this->dog = $dog;
        $this->callName = $dog->callName;
        $this->regName = $dog->regName;
        $this->slug = $dog->slug;
        $this->mped_id = $dog->mped_id;
        $this->fped_id = $dog->fped_id;
        $this->clearances = $dog->clearances ?? '';
        $this->birthday = $dog->birthday?->format('Y-m-d') ?? '';
        $this->pedigree = $dog->pedigree ?? '';
        $this->pic = $dog->pic ?? '';
        $this->wpage = $dog->wpage ?? '';
        $this->colour = $dog->colour;
        $this->sex = $dog->sex;
        $this->dogstat = $dog->dogstat;
        $this->blurb = $dog->blurb ?? '';
    }

    public function updatedCallName(string $value): void
    {
        $this->slug = Str::slug($value);
    }

    public function save(): void
    {
        $validated = $this->validate();

        $this->dog->update($validated);

        session()->flash('success', 'Dog successfully updated.');

        $this->redirect(route('dogs.index'));
    }

    public function with(): array
    {
        return [
            'sires' => Mped::query()->orderBy('callName')->get(),
            'dames' => Fped::query()->orderBy('callName')->get(),
        ];
    }
};

?>

<div class="max-w-4xl mx-auto">
    <form wire:submit="save">
        <div class="mb-6 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dogs</h1>
                <p class="mt-1 text-sm text-gray-600">Edit dog: {{ $dog->callName }}</p>
            </div>
            <x-frm.button type="submit">Update Dog</x-frm.button>
        </div>
        <div class="max-w-3xl mx-auto bg-zinc-50 border border-staghorn-800 rounded-xl shadow-lg shadow-staghorn-800 mt-12">
            <div class="m-10 space-y-4 font-merri">
                <div class="flex space-x-4">
                    <div class="w-1/3">
                        <x-frm.label name="callName"/>
                        <x-frm.input name="callName" wire:model.live="callName"/>
                    </div>
                    <div class="w-2/3">
                        <x-frm.label name="regName"/>
                        <x-frm.input name="regName" wire:model="regName"/>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <div class="w-1/2">
                        <x-frm.label name="mped_id" label="Sire (Male Pedigree)"/>
                        <x-frm.select name="mped_id" wire:model="mped_id">
                            <option value="">Select a Sire</option>
                            @foreach($sires as $sire)
                                <option value="{{ $sire->id }}">{{ $sire->callName }} </option>
                            @endforeach
                        </x-frm.select>
                    </div>
                    <div class="w-1/2">
                        <x-frm.label name="fped_id" label="Dame (Female Pedigree)"/>
                        <x-frm.select name="fped_id" wire:model="fped_id">
                            <option value="">Select a Dame</option>
                            @foreach($dames as $dame)
                                <option value="{{ $dame->id }}">{{ $dame->callName }} </option>
                            @endforeach
                        </x-frm.select>
                    </div>
                </div>
                <div>
                    <x-frm.label name="Clearances"/>
                    <x-frm.textarea name="clearances" wire:model="clearances"/>
                </div>
                <div class="flex space-x-4">
                    <div class="w-1/2">
                        <x-frm.label name="birthday"/>
                        <x-frm.date name="birthday" wire:model="birthday"/>
                    </div>
                    <div class="w-1/2">
                        <x-frm.label name="pedigree"/>
                        <x-frm.input name="pedigree" wire:model="pedigree"/>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <div class="w-1/2">
                        <x-frm.label name="Picture"/>
                        <x-frm.input name="pic" wire:model="pic"/>
                    </div>
                    <div class="w-1/2">
                        <x-frm.label name="Web Page"/>
                        <x-frm.input name="wpage" wire:model="wpage"/>
                    </div>
                </div>
                <div class="flex space-x-4">
                    <div class="w-1/3">
                        <x-frm.label name="Colour"/>
                        <x-frm.select name="colour" wire:model="colour">
                            <option value="">Select colour</option>
                            <option value="Black">Black</option>
                            <option value="Yellow">Yellow</option>
                            <option value="Chocolate">Chocolate</option>
                        </x-frm.select>

                    </div>
                    <div class="w-1/3 text-center">
                        <x-frm.label name="Sex"/>
                        <div class="flex flex-col gap-2 mt-2 items-center">
                            <div class="flex flex-col items-start gap-2">
                                <x-frm.radio name="sex" value="Male" label="Male" wire:model="sex"/>
                                <x-frm.radio name="sex" value="Female" label="Female" wire:model="sex"/>
                            </div>
                        </div>
                    </div>

                    <div class="w-1/3">
                        <x-frm.label name="Status"/>
                        <x-frm.select name="dogstat" wire:model="dogstat">
                            <option value="">Select status</option>
                            <option value="A">Active</option>
                            <option value="P">Puppy</option>
                            <option value="G">Greeter</option>
                            <option value="R">Retires</option>
                            <option value="RB">Rainbow</option>
                        </x-frm.select>

                    </div>
                </div>
                <div>
                    <x-frm.label name="Comment on dog"/>
                    <x-frm.textarea name="blurb" wire:model="blurb"/>
                </div>
                <div>
                    <div class="w-1/4">
                        <x-frm.label name="Slug"/>
                        <x-frm.input name="slug" wire:model.live="slug"/>
                    </div>
                </div>
                <div class="flex justify-end gap-4 pt-4">
                    <a href="{{ route('dogs.index') }}" wire:navigate>
                        <x-frm.button type="button" class="bg-zinc-400 hover:bg-zinc-500">
                            Cancel
                        </x-frm.button>
                    </a>
                    <x-frm.button type="submit">
                        Update Dog
                    </x-frm.button>
                </div>
            </div>

        </div>

    </form>
</div>
