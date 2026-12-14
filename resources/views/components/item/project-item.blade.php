@props(['project', 'index' => null])

<article class="group flex flex-col bg-white dark:bg-[#151715] rounded-2xl border border-stone-200/90 dark:border-[#252825] overflow-hidden hover:border-lime-600/50 dark:hover:border-lime-400/50 hover:shadow-[0_12px_32px_-16px_rgba(20,20,19,0.12)] dark:hover:shadow-[0_12px_32px_-16px_rgba(0,0,0,0.6)] transition-all duration-300">
    {{-- Thumbnail --}}
    <a href="{{ route('project.detail', $project) }}" class="block relative aspect-[16/10] overflow-hidden bg-stone-100 dark:bg-[#1C1F1C] border-b border-stone-200/70 dark:border-[#252825]">
        <img
            src="{{ $project->image ?: 'https://placehold.co/800x500/f3f2ec/78716c?text=No+Preview' }}"
            onerror="this.onerror=null;this.src='https://placehold.co/800x500/f3f2ec/78716c?text=Image+Unavailable';"
            alt="{{ $project->nama_project }}"
            loading="lazy"
            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.04]">

        @if($index)
        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/90 dark:bg-[#0D0E0D]/85 backdrop-blur-sm border border-stone-200/80 dark:border-[#252825] font-mono text-[11px] font-medium text-stone-700 dark:text-stone-300">
            {{ str_pad($index, 2, '0', STR_PAD_LEFT) }}
        </span>
        @endif
    </a>

    {{-- Card Body --}}
    <div class="p-5 sm:p-6 flex flex-col flex-grow justify-between gap-5">
        <div class="space-y-2">
            <div class="flex items-center justify-between gap-2 font-mono text-[11px] uppercase tracking-[0.14em] text-stone-500 dark:text-stone-400">
                <span>{{ $project->jenis }}</span>
                <span>{{ $project->tahun }}</span>
            </div>

            <a href="{{ route('project.detail', $project) }}" class="block">
                <h3 class="text-lg sm:text-xl font-bold tracking-tight text-[#141413] dark:text-[#F4F4F0] group-hover:text-lime-700 dark:group-hover:text-lime-400 transition-colors">
                    {{ $project->nama_project }}
                </h3>
            </a>
        </div>

        {{-- Footer Actions --}}
        <div class="pt-4 border-t border-stone-100 dark:border-[#252825] flex items-center justify-between gap-3">
            <a href="{{ route('project.detail', $project) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#141413] dark:text-stone-200 hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                <span>Case Study</span>
                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>

            <div class="flex items-center gap-2">
                @if ($project->link_github)
                <a href="{{ $project->link_github }}" target="_blank" rel="noopener" title="Source on GitHub"
                    class="p-2 rounded-lg border border-stone-200 dark:border-[#252825] text-stone-500 dark:text-stone-400 hover:text-[#141413] dark:hover:text-white hover:border-stone-400 dark:hover:border-stone-500 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.041-1.416-4.041-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                    </svg>
                </a>
                @endif

                @if ($project->link_project)
                <a href="{{ $project->link_project }}" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-stone-100 dark:bg-white/5 text-stone-700 dark:text-stone-300 hover:bg-lime-600 hover:text-white dark:hover:bg-lime-400 dark:hover:text-[#141413] font-mono text-[11px] font-medium transition-colors">
                    <span>Live</span>
                    <span>↗</span>
                </a>
                @endif
            </div>
        </div>
    </div>
</article>
