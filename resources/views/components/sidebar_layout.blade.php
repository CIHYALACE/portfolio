<x-layout>
    <div class="flex h-screen">
        <div class="w-1/5 h-full flex flex-col" data-aos="slide-right">
            @include('layouts.sidebar')
        </div>
        <div class="flex-1 overflow-auto">
            {{ $slot }}
        </div>
    </div>
</x-layout>