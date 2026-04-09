<?php
use Livewire\Component;

new class extends Component {
    public $images = [['src' => '/assets/img/2.png', 'cols' => 'col-span-8', 'rows' => 'row-span-4'], ['src' => '/assets/img/3.png', 'cols' => 'col-span-4', 'rows' => 'row-span-2'], ['src' => '/assets/img/5.png', 'cols' => 'col-span-4', 'rows' => 'row-span-3'], ['src' => '/assets/img/6.png', 'cols' => 'col-span-8', 'rows' => 'row-span-5'], ['src' => '/assets/img/7.png', 'cols' => 'col-span-4', 'rows' => 'row-span-4']];
};
?>

<div x-data="{ open: false, activeImg: '' }" class="bg-[#F5E9D8] py-10 px-4 overflow-hidden">
    <!-- Header Section -->
    <div x-data="{ show: false }" x-intersect="show = true" class="text-center mb-20">
        <span class="font-poppins text-[10px] tracking-[0.8em] text-stone-400 uppercase block mb-4">
            A Glimpse of Our Love
        </span>
        <h2 x-show="show" x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0 translate-y-8" x-transition:enter-end="opacity-100 translate-y-0"
            class="font-utama text-red-950 text-6xl md:text-7xl">
            Our Gallery
        </h2>
        <div class="w-12 h-px bg-stone-300 mx-auto mt-8"></div>
    </div>

    <!-- Gallery Grid -->
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-12 gap-4 auto-rows-[80px] md:auto-rows-[100px]">
            @foreach ($images as $index => $img)
                <div x-data="{ show: false }" x-intersect="show = true"
                    @click="open = true; activeImg = '{{ $img['src'] }}'"
                    class="{{ $img['cols'] }} {{ $img['rows'] }} group relative cursor-pointer overflow-hidden rounded-2xl shadow-sm transition-all duration-1500"
                    :style="'transition-delay: ' + ({{ $index }} * 150) + 'ms'"
                    :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-16'">

                    <!-- Overlay Shadow on Hover -->
                    <div
                        class="absolute inset-0 bg-stone-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10">
                    </div>

                    <img src="{{ $img['src'] }}"
                        class="w-full h-full object-cover transform scale-105 group-hover:scale-110 transition duration-2000 ease-out"
                        alt="Wedding Moments">
                </div>
            @endforeach
        </div>
    </div>

    <!-- Wedding Quotes Section -->
    <div x-data="{ show: false }" x-intersect="show = true" class="mt-10 mb-20 text-center px-4">
        <div x-show="show" x-transition:enter="transition cubic-bezier(0.4, 0, 0.2, 1) duration-[2000ms]"
            x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0"
            class="max-w-2xl mx-auto space-y-6">

            <!-- Icon Dekoratif Bunga/Dedaunan (Opsional) -->
            <div class="flex justify-center mb-6 text-stone-300">
                <img src="/assets/png/redflower.png" alt="" class="w-16 h-auto grayscale opacity-40">
            </div>

            <p class="font-utama text-stone-700 text-sm italic leading-relaxed tracking-wide">
                "Aku ingin mencintaimu dengan sederhana; dengan kata yang tak sempat diucapkan kayu kepada api yang
                menjadikannya abu."
            </p>
        </div>
    </div>

    <!-- Simple Lightbox Modal -->
    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @keydown.escape.window="open = false"
        class="fixed inset-0 z-999 flex items-center justify-center bg-stone-950/90 p-4" x-cloak>
        <button @click="open = false"
            class="absolute top-6 right-6 text-white hover:rotate-90 transition-transform duration-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <img :src="activeImg" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl object-contain">
    </div>
</div>
