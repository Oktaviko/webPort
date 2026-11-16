<x-public.layout title="Pengalaman">
    @php
        $experiences = [
            ['company' => 'PT Contoh Teknologi', 'position' => 'Web Developer', 'period' => '2022 – Sekarang', 'description' => 'Mengembangkan dan merawat aplikasi internal perusahaan menggunakan Laravel.'],
            ['company' => 'CV Digital Kreatif', 'position' => 'Junior Programmer', 'period' => '2020 – 2022', 'description' => 'Membuat website company profile dan sistem informasi untuk klien.'],
        ];
    @endphp

    <h1 class="text-3xl font-bold tracking-tight">Pengalaman Kerja</h1>
    <p class="mt-2 text-zinc-600">Tempat-tempat saya pernah bekerja.</p>

    <ol class="mt-10 space-y-10 border-l-2 border-zinc-200 pl-6">
        @foreach ($experiences as $job)
            <li class="relative">
                <span class="absolute -left-[31px] top-1.5 h-3 w-3 rounded-full bg-indigo-600 ring-4 ring-white"></span>
                <p class="text-sm text-zinc-500">{{ $job['period'] }}</p>
                <h3 class="mt-1 font-semibold">{{ $job['position'] }} · {{ $job['company'] }}</h3>
                <p class="mt-2 text-zinc-600">{{ $job['description'] }}</p>
            </li>
        @endforeach
    </ol>
</x-public.layout>