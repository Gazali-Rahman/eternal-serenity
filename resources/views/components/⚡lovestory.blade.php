<?php
use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="bg-[#F5E9D8] py-10 px-4 overflow-hidden relative">


    <!-- Header Section -->
    <div x-data="{ show: false }" x-intersect="show = true" class="relative flex flex-col items-center mb-10">
        <div class="w-px h-24 bg-stone-800 mb-10 origin-top transition-transform duration-[1.5s]"
            :class="show ? 'scale-y-100' : 'scale-y-0'"></div>

        <span class="font-poppins text-[10px] tracking-[1em] text-stone-400 uppercase block mb-4 ml-2">The
            Chronicles</span>
        <h2 class="font-utama text-stone-800 text-6xl md:text-7xl tracking-tighter text-center">
            Our <span class="italic font-light text-red-950">Story</span>
        </h2>
    </div>
    <div class="max-w-xl mx-auto px-4">
        <div class="relative border-l border-red-950 ml-4 pl-7 space-y-15 py-4">

            <!-- Story 1 -->
            <div x-data="{ show: false }" x-intersect.margin.-20%="show = true"
                class="relative transition-all duration-1000"
                :class="show ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-10'">

                <!-- Bullet Point on Line -->
                <div
                    class="absolute -left-[36.5px] top-2 w-4 h-4 rounded-full bg-[#F9F8F6] border border-stone-300 flex items-center justify-center">
                    <div class="w-1.5 h-1.5 rounded-full bg-red-950"></div>
                </div>

                <div class="space-y-2">
                    <span class="font-poppins text-[10px] tracking-[0.4em] text-stone-400 uppercase">2021</span>
                    <h4 class="font-utama text-stone-800 text-xl  leading-none">Pertemuan Pertama</h4>
                    <p class="font-poppins text-xs md:text-[13px] text-stone-500 leading-relaxed max-w-sm italic pt-2">
                        "Bukan sekadar kebetulan, tapi skenario langit yang mempertemukan dua jiwa asing menjadi satu
                        frekuensi."
                    </p>
                </div>
            </div>

            <!-- Story 2 -->
            <div x-data="{ show: false }" x-intersect.margin.-20%="show = true"
                class="relative transition-all duration-1000 delay-150"
                :class="show ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-10'">

                <div
                    class="absolute -left-[36.5px] top-2 w-4 h-4 rounded-full bg-[#F9F8F6] border border-stone-300 flex items-center justify-center">
                    <div class="w-1.5 h-1.5 rounded-full bg-red-950"></div>
                </div>

                <div class="space-y-2">
                    <span class="font-poppins text-[10px] tracking-[0.4em] text-stone-400 uppercase">2023</span>
                    <h4 class="font-utama text-stone-800 text-xl  leading-none">Ikatan Janji</h4>
                    <p class="font-poppins text-xs md:text-[13px] text-stone-500 leading-relaxed max-w-sm italic pt-2">
                        "Dua cincin, satu tekad. Kami memilih melangkah lebih jauh, membuktikan bahwa cinta butuh rumah
                        untuk pulang."
                    </p>
                </div>
            </div>

            <!-- Story 3 -->
            <div x-data="{ show: false }" x-intersect.margin.-20%="show = true"
                class="relative transition-all duration-1000 delay-300"
                :class="show ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-10'">

                <div
                    class="absolute -left-[36.5px] top-2 w-4 h-4 rounded-full bg-[#F9F8F6] border border-stone-300 flex items-center justify-center">
                    <div class="w-1.5 h-1.5 rounded-full bg-red-950"></div>
                </div>

                <div class="space-y-2">
                    <span class="font-poppins text-[10px] tracking-[0.4em] text-stone-400 uppercase">2024</span>
                    <h4 class="font-utama text-stone-800 text-xl  leading-none">Awal Selamanya</h4>
                    <p class="font-poppins text-xs md:text-[13px] text-stone-500 leading-relaxed max-w-sm italic pt-2">
                        "Hari ini bukan akhir perjalanan, melainkan bab pembuka dari petualangan panjang yang kami tulis
                        bersama."
                    </p>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer Signature Left Aligned -->
    <div x-data="{ show: false }" x-intersect="show = true" class="max-w-xl mx-auto px-4 mt-10 ml-10 md:ml-auto">
        <div class="transition-all duration-[2s]" :class="show ? 'opacity-100' : 'opacity-0'">
            <p class="font-script text-stone-400 text-3xl mb-2">To be continued...</p>
            <div class="h-px w-24 bg-stone-300"></div>
            <h3 class="font-utama text-stone-800 text-[10px] tracking-[0.6em] uppercase mt-4 opacity-50">Endless Love
            </h3>
        </div>
    </div>
</div>
