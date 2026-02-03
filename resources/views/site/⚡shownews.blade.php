<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::main')]
#[Title('Show News')]
class extends Component {
    //
};
?>

<div class="mx-auto max-w-7xl ">
    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
        <div class="pt-8 pl-20 ">
            <img src="{{ asset('images/shownews.jpg') }}" alt="">
        </div>
        <div class="p-6 bg-white ">
            <p class="px-4 pt-4 mx-auto prose-xl prose-p lg:px-16">
                We continue to enjoy shows, both here in Canada and throughout the United States. Staghorn is always
                well represented and enjoy a respectable outcome. Linda has continued to judge Sweepstakes at
                Labrador Specialties and has truly enjoyed the honour of being asked to do so by the clubs. I have
                enjoyed travelling to Winnipeg, Edmonton, New York State as well as several Ontario locations.
            </p>
            <p class="px-4 pt-4 mx-auto prose-xl prose-p lg:px-16">
                I'm proud of all my dogs and couldn't be happier with the direction we've taken in our breeding
                program here at Staghorn. Win or lose, I am always happiest that I am taking the dog home that I am.
                There’s an old saying that says “everyone thinks their dog is the best. And no one is wrong
            </p>
            <p class="px-4 pt-4 mx-auto prose-xl prose-p lg:px-16">
                We hope to see you along the way!
            </p>
        </div>
    </div>
</div>
