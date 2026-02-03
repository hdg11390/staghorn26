<?php

use App\Models\Dog;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

new #[Layout('layouts::pedi')]
#[Title('Pedigree')]
class extends Component {
    public Dog $dog;


    public function mount(Dog $dog): void
    {
        $this->dog = $dog->load(['mped', 'fped']);
    }
};
?>
<div class="container">

    <div class="Picture"><img class="img" src="{{ asset('images/weblogo.png') }}" alt="logo"></div>
    <div class="Pedigree">
        <h1>Pedigree of: {{ $dog->regName }}</h1>
    </div>
    <div class="CallName">Call Name: <strong> {{ $dog->callName }}</strong></div>
    <div class="Birthday">Date of Birth:
        <strong>{{ $dog->birthday->format(' F d, Y ') }}</strong></div>
    <div class="Colour">Colour: <strong>{{ $dog->colour }}</strong></div>
    <div class="Sex">Sex: <strong> {{ $dog->sex }}</strong></div>
    <div class="Footer">

    </div>

    <div class="Table">

        <table class="tg">
            <tbody>
            <tr>
                <td class="tg-0lax" rowspan="8">{{ $dog->mped->regName }} </td>
                <td class="tg-0lax" rowspan="4">{{ $dog->mped->sire }} </td>
                <td class="tg-0lax" rowspan="2">{{ $dog->mped->sFather }} </td>
                <td class="tg-03ax">{{ $dog->mped->sfFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->mped->sfMother }} </td>
            </tr>
            <tr>
                <td class="tg-0lax" rowspan="2">{{ $dog->mped->sMother }} </td>
                <td class="tg-03ax">{{ $dog->mped->smFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->mped->smMother }} </td>
            </tr>
            <tr>
                <td class="tg-0lax" rowspan="4"> {{ $dog->mped->dame }}  </td>
                <td class="tg-0lax" rowspan="2">{{ $dog->mped->dFather }} </td>
                <td class="tg-03ax">{{ $dog->mped->dfFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->mped->dfMother }} </td>
            </tr>
            <tr>
                <td class="tg-0lax" rowspan="2">{{ $dog->mped->dMother }} </td>
                <td class="tg-03ax">{{ $dog->mped->dmFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->mped->dmMother }} </td>
            </tr>
            <tr>
                <td class="tg-02ax">PARENTS</td>
                <td class="tg-02ax">GRAND PARENTS</td>
                <td class="tg-02ax">GREAT GRAND PARENTS</td>
                <td class="tg-02ax">GREAT GREAT GRAND PARENTS</td>
            </tr>

            <tr>
                <td class="tg-0lax" rowspan="8">{{ $dog->fped->regName }} </td>
                <td class="tg-0lax" rowspan="4">{{ $dog->fped->sire }} </td>
                <td class="tg-0lax" rowspan="2">{{ $dog->fped->sFather }} </td>
                <td class="tg-03ax">{{ $dog->fped->sfFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->fped->sfMother }} </td>
            </tr>
            <tr>
                <td class="tg-0lax" rowspan="2">{{ $dog->fped->sMother }} </td>
                <td class="tg-03ax">{{ $dog->fped->smFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->fped->smMother }} </td>
            </tr>
            <tr>
                <td class="tg-0lax" rowspan="4">{{ $dog->fped->dame }} </td>
                <td class="tg-0lax" rowspan="2">{{ $dog->fped->dFather }} </td>
                <td class="tg-03ax">{{ $dog->fped->dfFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->fped->dfMother }} </td>
            </tr>
            <tr>
                <td class="tg-0lax" rowspan="2">{{ $dog->fped->dMother }} </td>
                <td class="tg-03ax">{{ $dog->fped->dmFather }} </td>
            </tr>
            <tr>
                <td class="tg-03ax">{{ $dog->fped->dmMother }} </td>
            </tr>
            </tbody>

        </table>




</div>
    <p class="knawl">"This pedigree is certified true and correct to the best of my knowledge"</p>
</div>

