<x-public.layout title="Projects">
    @php
        $projects = [
            ['title' => 'Sistem Inventaris', 'year' => 2024, 'description' => 'Aplikasi pencatatan stok barang untuk toko kecil.', 'tech' => ['Laravel', 'MySQL']],
            ['title' => 'Website Company Profile', 'year' => 2023, 'description' => 'Website profil perusahaan dengan halaman admin.', 'tech' => ['PHP', 'Bootstrap']],
            ['title' => 'Aplikasi Kasir', 'year' => 2022, 'description' => 'Kasir sederhana dengan laporan penjualan harian.', 'tech' => ['Laravel', 'Tailwind']],
            ['title' => 'Sistem Absensi', 'year' => 2021, 'description' => 'Absensi karyawan berbasis web dengan rekap bulanan.', 'tech' => ['PHP', 'MySQL']],
        ];
    @endphp

    <h1 class="text-3xl font-bold tracking-tight">Projects</h1>
    <p class="mt-2 text-zinc-600">Project yang pernah saya kerjakan.</p>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($projects as $project)
            <x-public.project-card :project="$project" />
        @endforeach
    </div>
</x-public.layout>