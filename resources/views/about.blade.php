<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="bg-white rounded-2xl border border-gray-200 p-7 shadow-sm mb-6">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-5 bg-gray-800 rounded-full"></div>
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Profil</h3>
        </div>
        <div class="space-y-3">
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-400 font-medium mb-0.5">Nama</p>
                <p class="text-sm font-semibold text-gray-800">{{ $nama }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-400 font-medium mb-0.5">NIM</p>
                <p class="text-sm font-semibold text-gray-800">{{ $nim }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-400 font-medium mb-0.5">Prodi</p>
                <p class="text-sm font-semibold text-gray-800">{{ $prodi }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-400 font-medium mb-0.5">Mata Kuliah</p>
                <p class="text-sm font-semibold text-gray-800">{{ $matakuliah }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-7 shadow-sm">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-5 bg-gray-800 rounded-full"></div>
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest">BELAJAR BAHASA PEMROGAMAN</h3>
        </div>
        <div class="flex flex-wrap gap-2">
            <span class="bg-gray-100 border border-gray-200 text-gray-700 text-xs px-4 py-1.5 rounded-full font-medium">HTML & CSS</span>
            <span class="bg-gray-100 border border-gray-200 text-gray-700 text-xs px-4 py-1.5 rounded-full font-medium">PHP</span>
            <span class="bg-gray-100 border border-gray-200 text-gray-700 text-xs px-4 py-1.5 rounded-full font-medium">Laravel</span>
            <span class="bg-gray-100 border border-gray-200 text-gray-700 text-xs px-4 py-1.5 rounded-full font-medium">MySQL</span>
            <span class="bg-gray-100 border border-gray-200 text-gray-700 text-xs px-4 py-1.5 rounded-full font-medium">Tailwind CSS</span>
        </div>
    </div>

</x-layout>