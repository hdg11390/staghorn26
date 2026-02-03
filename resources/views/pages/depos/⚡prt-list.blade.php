<?php

use App\Models\Depos;
use App\Models\Deposit;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::print')]
    #[Title('Print List')]
class extends Component {

    public function render()
    {
        return view('pages.depos.⚡prt-list', [
            'deposits' => Depos::orderBy('date')->get()
        ]);
    }
};
?>

<div>
    <div class="w-full mx-auto bg-white max-w-7xl">
        <div class="mb-6">
            Printed on {{ now()->format('F d, Y') }} at {{ now()->format('g:i a') }}
        </div>
        <div>
            <table class="w-full table-fixed">
                <thead class="p-4 uppercase font-merri ">
                <tr class="p-4 bg-staghorn-200">
                    <th class="w-2/12 pl-2 text-left">Name</th>
                    <th class="w-2/12 px-2 text-center ">Received</th>
                    <th class="w-1/12 px-2 text-center">Amount</th>
                    <th class="w-1/12 px-2 text-center ">Colour</th>
                    <th class="w-1/12 px-2 text-center ">Sex</th>
                    <th class="w-5/12 px-2">Comment</th>
                </tr>
                </thead>

                <tbody>
                @foreach($deposits as $deposit)
                    <tr class="border-b border-staghorn-200 ">
                        <td class="pl-2">{{ $deposit->name }}</td>
                        <td class="py-2 text-center">{{ $deposit->date?->format('M d Y') }}</td>
                        <td class="py-2 text-center"> {{ $deposit->amountForHumans() }}</td>
                        <td class="py-2 text-center">{{ is_array($deposit->colours) ? implode(', ', $deposit->colours) : $deposit->colours }}</td>
                        <td class="py-2 text-center">{{ $deposit->sex }}</td>
                        <td class="pl-3">{!! $deposit->comments !!}  </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
            <div class="mt-8">
            <button type="button" onclick="window.print()" class="bg-staghorn-700 text-staghorn-50 py-2 px-4
            rounded-md">
                Print Page
            </button>
            </div>
        </div>
    </div>
</div>
