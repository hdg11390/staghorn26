<nav class="sticky top-0 flex bg-white rounded shadow-sm">
    <div class="flex items-center gap-2 px-4 py-2">
        <img src="{{ asset('images/xsmbanner.jpg') }}" alt="banner">
    </div>
    <div class="items-center justify-end flex-1 hidden mr-10 md:flex ">

        <a href="/">
            <x-nav.menu-item>Home</x-nav.menu-item>
        </a>
        <a href="/about">
            <x-nav.menu-item>About Us</x-nav.menu-item>
        </a>

        <x-nav.menu-item class="group">
            <span>Our Dogs</span>
            <div
                class="absolute left-0 hidden bg-white border top-full whitespace-nowrap rounded-b-md
                border-staghorn-100 group-hover:block">
                <a href="/boys">
                    <x-nav.drop-item><span>Our Boys</span></x-nav.drop-item>
                </a>
                <a href="/girls">
                    <x-nav.drop-item><span>Our Girls</span></x-nav.drop-item>
                </a>
                <a href="/retired">
                    <x-nav.drop-item><span>Retired</span></x-nav.drop-item>
                </a>
                <a href="/rb-boys">
                    <x-nav.drop-item><span>Rainbow Boys</span></x-nav.drop-item>
                </a>
                <a href="/rb-girls">
                    <x-nav.drop-item><span>Rainbow Girls</span></x-nav.drop-item>
                </a>
            </div>
        </x-nav.menu-item>

        <x-nav.menu-item class="group">
            <span>News/Litters</span>
            <div
                class="absolute left-0 hidden bg-white border top-full whitespace-nowrap rounded-b-md border-staghorn-100 group-hover:block">
                <a href="/upcoming">
                    <x-nav.drop-item><span>Upcoming Litters</span></x-nav.drop-item>
                </a>
                <a href="/shownews">
                    <x-nav.drop-item><span>Show News</span></x-nav.drop-item>
                </a>
                <a href="/adults">
                    <x-nav.drop-item><span>Adults Available</span></x-nav.drop-item>
                </a>
            </div>
        </x-nav.menu-item>
        <a href="/contact-form">
            <x-nav.menu-item>Contact</x-nav.menu-item>
        </a>

    </div>


</nav>
