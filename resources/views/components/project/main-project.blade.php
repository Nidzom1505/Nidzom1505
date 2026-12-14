@props(['projects', 'categories'])

<main id="main-content" class="flex-grow max-w-6xl mx-auto w-full px-6 py-16 md:py-24">
    {{-- Header --}}
    <div class="pb-12 mb-12 border-b border-stone-200/80 dark:border-[#252825] space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-3">
                <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">
                    <span>Archive</span>
                    <span class="h-px w-10 bg-lime-600/40 dark:bg-lime-400/40"></span>
                    <span>{{ $projects->count() }} {{ Str::plural('Work', $projects->count()) }}</span>
                </div>
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[-0.03em] text-[#141413] dark:text-[#F4F4F0]">
                    Selected <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">Projects.</span>
                </h1>
                <p class="text-stone-600 dark:text-stone-400 max-w-xl">
                    Production builds, academic systems, and technical experiments across web, backend, and data.
                </p>
            </div>
        </div>

        {{-- Search + Filter Bar --}}
        <form action="{{ route('projects') }}" method="GET" class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            {{-- Filter pills --}}
            <div class="flex flex-wrap items-center gap-2">
                <label class="cursor-pointer">
                    <input type="radio"
                        name="filter"
                        value=""
                        class="hidden peer"
                        onchange="this.form.submit()" {{ !request('filter') ? 'checked' : '' }}>
                    <span class="inline-block px-4 py-2 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-xs font-semibold text-stone-600 dark:text-stone-300 transition-colors
                        peer-checked:bg-[#141413] peer-checked:border-[#141413] peer-checked:text-white
                        dark:peer-checked:bg-lime-400 dark:peer-checked:border-lime-400 dark:peer-checked:text-[#141413]
                        hover:border-stone-400 dark:hover:border-stone-500">
                        All
                    </span>
                </label>

                @foreach($categories as $cat)
                <label class="cursor-pointer">
                    <input type="radio"
                        name="filter"
                        value="{{ $cat }}"
                        class="hidden peer"
                        onchange="this.form.submit()"
                        {{ request('filter') == $cat ? 'checked' : '' }}>
                    <span class="inline-block px-4 py-2 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-xs font-semibold text-stone-600 dark:text-stone-300 transition-colors
                        peer-checked:bg-[#141413] peer-checked:border-[#141413] peer-checked:text-white
                        dark:peer-checked:bg-lime-400 dark:peer-checked:border-lime-400 dark:peer-checked:text-[#141413]
                        hover:border-stone-400 dark:hover:border-stone-500">
                        {{ $cat }}
                    </span>
                </label>
                @endforeach
            </div>

            {{-- Search input --}}
            <div class="relative w-full lg:w-72">
                <input type="text" name="search" placeholder="Search projects..."
                    value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2.5 text-sm bg-white dark:bg-[#151715] text-[#141413] dark:text-stone-100 placeholder:text-stone-400 border border-stone-200 dark:border-[#252825] rounded-xl focus:border-lime-600 dark:focus:border-lime-400 focus:outline-none transition-colors">
                <svg class="w-4 h-4 absolute left-3.5 top-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
        </form>
    </div>

    {{-- Grid --}}
    @if($projects->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
        @foreach($projects as $project)
            <x-item.project-item :project="$project" :index="$loop->iteration" />
        @endforeach
    </div>
    @else
    <div class="text-center py-24 bg-white dark:bg-[#151715] rounded-2xl border border-dashed border-stone-300 dark:border-[#252825]">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-stone-400 mb-2">No Match</p>
        <h3 class="text-lg font-bold text-[#141413] dark:text-white mb-2">No projects match your filter</h3>
        <a href="{{ route('projects') }}" class="inline-block mt-3 text-xs font-mono uppercase tracking-wider text-lime-700 dark:text-lime-400 hover:underline">
            Reset filters →
        </a>
    </div>
    @endif
</main>
