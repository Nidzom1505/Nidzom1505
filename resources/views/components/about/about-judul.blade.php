@props(['nama', 'tagline', 'tahun', 'total', 'link_cv'])

<div class="lg:col-span-7 space-y-8">
    <div class="space-y-5">
        <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">
            <span class="w-2 h-2 rounded-full bg-lime-600 dark:bg-lime-400"></span>
            <span>About &amp; Background</span>
        </div>

        <h1 class="text-5xl sm:text-6xl font-extrabold tracking-[-0.035em] leading-[1.04] text-[#141413] dark:text-[#F4F4F0]">
            Building practical <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">solutions</span>, not just code.
        </h1>

        <p class="text-base sm:text-lg text-stone-600 dark:text-stone-400 leading-relaxed max-w-xl">
            Halo, saya <strong class="font-semibold text-[#141413] dark:text-stone-100">{{ $nama }}</strong>. {{ $tagline }}
        </p>
    </div>

    {{-- Hairline Metrics + Resume CTA --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4">
        <div class="p-5 bg-white dark:bg-[#151715] rounded-2xl border border-stone-200/90 dark:border-[#252825]">
            <p class="font-mono text-[11px] uppercase tracking-[0.16em] text-stone-400 mb-2">Years Building</p>
            <p class="text-3xl font-extrabold tracking-tight text-[#141413] dark:text-white">
                {{ $tahun }}<span class="text-lime-600 dark:text-lime-400">+</span>
                <span class="text-xs font-medium text-stone-400">yrs</span>
            </p>
        </div>

        <div class="p-5 bg-white dark:bg-[#151715] rounded-2xl border border-stone-200/90 dark:border-[#252825]">
            <p class="font-mono text-[11px] uppercase tracking-[0.16em] text-stone-400 mb-2">Projects</p>
            <p class="text-3xl font-extrabold tracking-tight text-[#141413] dark:text-white">
                {{ $total }}
                <span class="text-xs font-medium text-stone-400">done</span>
            </p>
        </div>

        <a href="{{ $link_cv }}" target="_blank" rel="noopener"
            class="col-span-2 sm:col-span-1 group p-5 rounded-2xl bg-[#141413] dark:bg-lime-400 text-white dark:text-[#141413] hover:bg-lime-700 dark:hover:bg-lime-300 flex flex-col justify-between transition-colors">
            <p class="font-mono text-[11px] uppercase tracking-[0.16em] text-stone-400 dark:text-[#141413]/70 mb-2">Resume</p>
            <p class="text-base font-bold flex items-center justify-between">
                <span>View PDF</span>
                <span class="transition-transform group-hover:translate-x-1">↗</span>
            </p>
        </a>
    </div>
</div>
