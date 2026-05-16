<nav class="bg-gray-800 px-6 py-4 flex items-center justify-between">
    <span class="text-white font-semibold text-lg">MyProfile</span>
    <div class="flex gap-4">
        <x-nav-link href="/home" :active="request()->is('home')">Home</x-nav-link>
        <x-nav-link href="/blog" :active="request()->is('blog')">Blog</x-nav-link>
        <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
        <x-nav-link href="/kontak" :active="request()->is('kontak')">Contact</x-nav-link>
    </div>
</nav>