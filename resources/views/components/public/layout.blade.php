@props(['title' => null])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-zinc-800 antialiased">
    <header class="border-b border-zinc-200">
        <nav class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="text-lg font-semibold">{{ config('app.name') }}</a>

            <ul class="flex gap-6 text-sm">
                <li><a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a></li>
                <li><a href="{{ route('projects') }}" class="hover:text-indigo-600">Projects</a></li>
                <li><a href="{{ route('experience') }}" class="hover:text-indigo-600">Pengalaman</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-indigo-600">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-12">
        {{ $slot }}
    </main>

    <footer class="border-t border-zinc-200">
        <div class="mx-auto max-w-5xl px-6 py-6 text-sm text-zinc-500">
            © {{ date('Y') }} {{ config('app.name') }}
        </div>
    </footer>
</body>
</html>