<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'Website Saya' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <x-navbar></x-navbar>

    <x-header>{{ $judul }}</x-header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        {{ $slot }}
    </main>

</body>
</html>