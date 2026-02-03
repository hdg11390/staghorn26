<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::main')]
#[Title('Adults Available')]
class extends Component {
    //
};
?>

<div class="mx-auto max-w-7xl ">
    <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
        <div class="pt-8 pl-20 ">
            <img src="{{ asset('images/adults.jpg') }}" alt="">
        </div>
        <div class="p-6 bg-white ">
            <p class="px-4 pt-4 mx-auto prose-xl prose-p lg:px-16">
                We are currently considering placing a few young adults. If you are interested, please feel free to
                email me, to discuss. We like to work with families who have expressed their interest and who are
                willing to wait for one of our girls. All are well socialized with good house manners, and make
                excellent family pets. Additionally, from time to time we assist in the re-homing of a Staghorn dog or a
                dog from a colleague breeder who has been sold and, for reasons beyond the dog's control, is being
                returned (such as its owners moving or divorcing.)
            </p>
            <p class="px-4 pt-4 mx-auto prose-xl prose-p lg:px-16">
                If you are interested in any other upcoming adults that become available, please email me now. In most
                cases, I work from a waiting list of approved families upon the retirement or return of a dog, so if I
                have heard from you and and you are approved for our waiting list, I can inform you as soon as a dog is
                available. Additionally, I am involved with a network of reputable breeders who also take back any dogs
                of their own breeding and work to re-home them to approved homes. So if I cannot provide you with a
                Staghorn dog, I most certainly could assist you to find a suitably well bred Labrador, if you decide to
                work with me on this.
            </p>
        </div>
    </div>
</div>
