<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="bg-white rounded-2xl border border-gray-200 p-7 shadow-sm">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-5 bg-gray-800 rounded-full"></div>
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Artikel Terbaru</h3>
        </div>

        <div class="divide-y divide-gray-100">
            <div class="py-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-gray-800 mb-2">Perjalanan Pertamaku Belajar Laravel</h2>
                        <p class="text-xs text-gray-500 leading-relaxed">Awalnya saya sama sekali tidak tahu apa itu framework. Setelah mencoba Laravel, saya mulai paham betapa pentingnya struktur kode yang rapi. Laravel mengajarkan saya cara berpikir yang lebih terorganisir dalam membangun aplikasi web.</p>
                    </div>
                    <span class="bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-full font-medium whitespace-nowrap">Laravel</span>
                </div>
            </div>

            <div class="py-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-gray-800 mb-2">Susahnya Belajar PHP di Awal</h2>
                        <p class="text-xs text-gray-500 leading-relaxed">PHP adalah bahasa pertama yang saya pelajari di perkuliahan. Banyak sintaks yang membingungkan di awal, tapi setelah rutin berlatih setiap hari, saya mulai terbiasa dan bahkan menikmati proses debugging yang menantang.</p>
                    </div>
                    <span class="bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-full font-medium whitespace-nowrap">PHP</span>
                </div>
            </div>

            <div class="py-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-gray-800 mb-2">Kenapa Saya Suka Tailwind CSS</h2>
                        <p class="text-xs text-gray-500 leading-relaxed">Sebelum kenal Tailwind, saya selalu kesulitan mengatur tampilan halaman web. Dengan Tailwind CSS, styling jadi jauh lebih cepat dan menyenangkan. Saya tidak perlu lagi bolak-balik antara file HTML dan CSS.</p>
                    </div>
                    <span class="bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-full font-medium whitespace-nowrap">CSS</span>
                </div>
            </div>

            <div class="py-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-gray-800 mb-2">Blade Engine yang Memudahkan Hidupku</h2>
                        <p class="text-xs text-gray-500 leading-relaxed">Tugas kuliah ini membuka mata saya tentang betapa powerful-nya Blade Engine. Dengan komponen yang bisa dipakai ulang, kode saya jadi lebih bersih dan tidak ada pengulangan yang tidak perlu. Ini adalah game changer bagi saya.</p>
                    </div>
                    <span class="bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-full font-medium whitespace-nowrap">Blade</span>
                </div>
            </div>
        </div>
    </div>

</x-layout>