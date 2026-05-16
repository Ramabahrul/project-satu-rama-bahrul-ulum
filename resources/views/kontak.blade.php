<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="bg-white rounded-2xl border border-gray-200 p-7 shadow-sm mb-6">
        <div class="flex items-center gap-2 mb-5">
            <div class="w-1 h-5 bg-gray-800 rounded-full"></div>
            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-widest">Hubungi Saya</h3>
        </div>

        <div class="space-y-4">
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white text-sm font-bold">@</div>
                <div>
                    <p class="text-xs text-gray-400 font-medium mb-0.5">Email</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $email }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white text-sm font-bold">WA</div>
                <div>
                    <p class="text-xs text-gray-400 font-medium mb-0.5">WhatsApp</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $wa }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white text-sm font-bold">IG</div>
                <div>
                    <p class="text-xs text-gray-400 font-medium mb-0.5">Instagram</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $ig }}</p>
                </div>
            </div>
        </div>
    </div>

</x-layout>