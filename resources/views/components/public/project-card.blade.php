@props(['project'])

<article class="flex flex-col overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm">
    <div class="h-40 bg-linear-to-br from-indigo-500 to-purple-600"></div>

    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs text-zinc-500">{{ $project['year'] }}</p>
        <h3 class="mt-1 font-semibold">{{ $project['title'] }}</h3>
        <p class="mt-2 flex-1 text-sm text-zinc-600">{{ $project['description'] }}</p>

        <div class="mt-4 flex flex-wrap gap-2">
            @foreach ($project['tech'] as $tech)
                <span class="rounded-full bg-zinc-100 px-2.5 py-1 text-xs text-zinc-700">{{ $tech }}</span>
            @endforeach
        </div>
    </div>
</article>