<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="bg-white rounded-2xl border border-gray-200 p-10 text-center mb-6 shadow-sm">
        
        <img src="{{ asset('foto.saya.jpeg') }}" 
             class="w-36 h-36 rounded-full object-cover mx-auto mb-5"
             alt="Foto Profil">

        <h2 class="text-2xl font-bold text-gray-800 mb-1">Rama Bahrul Ulum</h2>
        <p class="text-gray-400 text-sm mb-5 font-medium">Mahasiswa Teknik Informatika</p>

        <div class="flex flex-wrap justify-center gap-2">
            <span class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-full font-medium">Laravel</span>
            <span class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-full font-medium">PHP</span>
            <span class="bg-gray-800 text-white text-xs px-4 py-1.5 rounded-full font-medium">Tailwind CSS</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-7 shadow-sm">
        <div class="flex items-center gap-2 mb-3">
            <div class="w-1 h-5 bg-gray-800 rounded-full"></div>
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Bio Singkat</h3>
        </div>
        <p class="text-gray-600 text-sm leading-relaxed">
            Haiii, Saya Rama Bahrul Ulum, mahasiswa yang sedang belajar web development menggunakan Laravel dan Tailwind CSS. 
            Saya sangat senang belajar coding.
        </p>
    </div>

</x-layout>