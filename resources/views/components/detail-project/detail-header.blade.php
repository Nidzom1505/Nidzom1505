@props(['nama', 'tagline' => null, 'linkProject' => null])

<div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div class="max-w-3xl space-y-3">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">
            Case Study
        </p>
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-[-0.035em] leading-[1.05] text-[#141413] dark:text-[#F4F4F0]">
            {{ $nama }}
        </h1>
        @if($tagline)
        <p class="text-base sm:text-lg text-stone-600 dark:text-stone-400 leading-relaxed max-w-2xl">
            {{ $tagline }}
        </p>
        @endif
    </div>

    @if($linkProject)
    <div class="shrink-0">
        <a href="{{ $linkProject }}" target="_blank" rel="noopener"
            class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#141413] dark:bg-lime-400 text-white dark:text-[#141413] text-sm font-semibold hover:bg-lime-700 dark:hover:bg-lime-300 transition-colors">
            <span>Live Preview</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
            </svg>
        </a>
    </div>
    @endif
</div>
