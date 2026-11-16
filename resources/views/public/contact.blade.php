<x-public.layout title="Kontak">
    @php
        $contacts = [
            ['label' => 'Email', 'value' => 'email@contoh.com', 'url' => 'mailto:email@contoh.com'],
            ['label' => 'GitHub', 'value' => 'github.com/username', 'url' => 'https://github.com/username'],
            ['label' => 'LinkedIn', 'value' => 'linkedin.com/in/username', 'url' => 'https://linkedin.com/in/username'],
        ];
    @endphp

    <h1 class="text-3xl font-bold tracking-tight">Kontak</h1>
    <p class="mt-2 text-zinc-600">Tertarik bekerja sama atau sekadar menyapa? Hubungi saya lewat:</p>

    <ul class="mt-8 max-w-md divide-y divide-zinc-200 rounded-xl border border-zinc-200">
        @foreach ($contacts as $contact)
            <li>
                <a href="{{ $contact['url'] }}" class="flex items-center justify-between px-5 py-4 hover:bg-zinc-50">
                    <span class="font-medium">{{ $contact['label'] }}</span>
                    <span class="text-sm text-zinc-600">{{ $contact['value'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</x-public.layout>