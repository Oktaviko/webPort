<x-public.layout title="Home">
    @php
        // DATA DUMMY, nanti diganti data dari database
        $featured = [
            ['title' => 'Sistem Inventaris', 'year' => 2024, 'description' => 'Aplikasi pencatatan stok barang untuk toko kecil.', 'tech' => ['Laravel', 'MySQL']],
            ['title' => 'Website Company Profile', 'year' => 2023, 'description' => 'Website profil perusahaan dengan halaman admin.', 'tech' => ['PHP', 'Bootstrap']],
            ['title' => 'Aplikasi Kasir', 'year' => 2022, 'description' => 'Kasir sederhana dengan laporan penjualan harian.', 'tech' => ['Laravel', 'Tailwind']],
        ];
    @endphp

    <section class="py-8">
        <p class="text-sm font-medium text-indigo-600">Halo, saya</p>
        <h1 class="mt-2 text-4xl font-bold tracking-tight sm:text-5xl">Nama Kamu</h1>
        <p class="mt-4 max-w-2xl text-lg text-zinc-600">
            Web Developer yang suka membangun aplikasi web yang rapi dan berguna.
            Ini kumpulan project dan pengalaman kerja saya.
        </p>

        <div class="mt-8 flex gap-3">
            <a href="{{ route('projects') }}"
               class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">
                Lihat Project
            </a>
            <a href="{{ route('contact') }}"
               class="rounded-lg border border-zinc-300 px-5 py-2.5 text-sm font-medium hover:bg-zinc-50">
                Hubungi Saya
            </a>
        </div>
    </section>

    <section class="mt-16">
        <h2 class="text-2xl font-semibold">Project Pilihan</h2>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featured as $project)
                <x-public.project-card :project="$project" />
            @endforeach
        </div>
    </section>
</x-public.layout>