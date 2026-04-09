<?php
use Livewire\Component;

new class extends Component {
    // Data Dummy untuk Guest Book
    public $messages = [
        [
            'name' => 'Saraswati',
            'status' => 'Hadir',
            'comment' => 'Selamat menempuh hidup baru Manh & Yen! Semoga cinta kalian terus mekar seperti bunga di musim semi. Bahagia selamanya!',
        ],
        [
            'name' => 'Dimas & Anya',
            'status' => 'Hadir',
            'comment' => 'Barakallah untuk kalian berdua! Maaf belum bisa hadir langsung karena jarak, tapi doa kami menyertai setiap langkah kalian.',
        ],
        [
            'name' => 'Raka Putra',
            'status' => 'Berhalangan',
            'comment' => 'Happy wedding ya! Semoga acaranya lancar sampai akhir. Amin!',
        ],
        [
            'name' => 'Siti Nurhaliza',
            'status' => 'Ragu-ragu',
            'comment' => 'Selamat ya! InsyaAllah diusahakan hadir kalau jadwal kerjanya aman. Langgeng terus!',
        ],
        [
            'name' => 'Siti Nurhaliza',
            'status' => 'Ragu-ragu',
            'comment' => 'Selamat ya! InsyaAllah diusahakan hadir kalau jadwal kerjanya aman. Langgeng terus!',
        ],
        [
            'name' => 'Siti Nurhaliza',
            'status' => 'Ragu-ragu',
            'comment' => 'Selamat ya! InsyaAllah diusahakan hadir kalau jadwal kerjanya aman. Langgeng terus!',
        ],
    ];
};
?>

<div class="bg-[#F5E9D8] py-10 px-4 overflow-hidden">
    <div class="max-w-2xl mx-auto">

        <!-- Header Section -->
        <div x-data="{ show: false }" x-intersect="show = true" class="text-center mb-16">
            <span
                class="font-poppins text-[10px] tracking-[0.8em] text-red-950/50 uppercase block mb-4">Reservation</span>
            <h2 class="font-utama text-red-950 text-5xl">Guest Book</h2>
        </div>

        <div class="space-y-12">

            <!-- RSVP Form Card -->
            <div x-data="{ show: false }" x-intersect="show = true"
                class="bg-white/40 backdrop-blur-sm p-8 md:p-10 rounded-4xl border border-red-950/5 shadow-sm transition-all duration-1000"
                :class="show ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'">

                <form action="#" class="space-y-6">
                    <!-- Nama -->
                    <div class="space-y-2">
                        <label class="font-poppins text-[10px] tracking-[0.3em] text-red-950/60 uppercase ml-1">Nama
                            Lengkap</label>
                        <input type="text" placeholder="Masukkan nama Anda"
                            class="w-full bg-white/80 mt-2 border-none rounded-xl px-6 py-2 focus:ring-2 focus:ring-red-950/10 transition-all font-poppins text-sm placeholder:text-stone-300 text-red-950">
                    </div>

                    <!-- Konfirmasi Kehadiran -->
                    <div class="space-y-2">
                        <label
                            class="font-poppins text-[10px] tracking-[0.3em] text-red-950/60 uppercase ml-1">Konfirmasi
                            Kehadiran</label>
                        <select
                            class="w-full bg-white/80 border-none mt-2 rounded-xl px-6 py-2 focus:ring-2 focus:ring-red-950/10 transition-all font-poppins text-sm  text-red-950/70 appearance-none">
                            <option>Akan Hadir</option>
                            <option>Masih Ragu</option>
                            <option>Berhalangan Hadir</option>
                        </select>
                    </div>

                    <!-- Pesan/Ucapan -->
                    <div class="space-y-2">
                        <label class="font-poppins text-[10px] tracking-[0.3em] text-red-950/60 uppercase ml-1">Doa &
                            Ucapan</label>
                        <textarea rows="4" placeholder="Tulis doa manis untuk Manh & Yen..."
                            class="w-full bg-white/80 border-none mt-2 rounded-xl px-6 py-2 focus:ring-2 focus:ring-red-950/10 transition-all font-poppins text-sm  resize-none placeholder:text-stone-300 text-red-950"></textarea>
                    </div>

                    <button
                        class="w-full bg-red-950 text-[#F5E9D8] font-poppins text-[11px] tracking-[0.4em] uppercase py-5 rounded-2xl hover:bg-red-900 transition-all duration-300 shadow-lg shadow-red-950/20">
                        Kirim Pesan Kehadiran
                    </button>
                </form>
            </div>

            <!-- Display Messages (Guest Book List) -->
            <div class="space-y-8 pt-8">
                <div class="flex items-center gap-4">
                    <h3 class="font-utama text-red-950 text-2xl  whitespace-nowrap">Wishes from Friends</h3>
                    <div class="h-px w-full bg-red-950"></div>
                </div>

                <div class="space-y-6 max-h-[500px]  rounded-2xl  overflow-y-auto pr-4 custom-scrollbar">

                    @foreach ($messages as $msg)
                        <!-- Card Ucapan Dinamis -->
                        <div class="group px-2  py-2 space-y-2 transition-all hover:border-red-950">
                            <div class="flex items-center gap-3">
                                <h5 class="font-utama text-red-950 text-base">{{ $msg['name'] }}</h5>
                                <span class="w-1 h-1 rounded-full bg-red-950/20"></span>
                                <span
                                    class="text-[9px] font-poppins text-red-950/40 uppercase tracking-widest">{{ $msg['status'] }}</span>
                            </div>
                            <p
                                class="font-poppins text-xs text-red-950/70 leading-relaxed italic opacity-80 group-hover:opacity-100">
                                "{{ $msg['comment'] }}"
                            </p>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

        <!-- Footer Note -->
        <p class="mt-20 text-center font-poppins text-[9px] tracking-[0.3em] text-red-950/30 uppercase italic">
            Thank you for being part of our story
        </p>
    </div>
</div>

<style>
    /* Custom Scrollbar Berwarna Red-950 */
    .custom-scrollbar::-webkit-scrollbar {
        width: 2px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #450a0a3e;
        /* Red-950 */
        border-radius: 10px;
    }
</style>
