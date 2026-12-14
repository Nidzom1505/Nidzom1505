@props(['biografi'])

<section class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start pb-20 border-b border-stone-200/80 dark:border-[#252825]">
    <div class="lg:col-span-4 space-y-2">
        <p class="font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">01 / Biography</p>
        <h2 class="text-3xl font-extrabold tracking-tight text-[#141413] dark:text-[#F4F4F0]">
            A little bit <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">about me.</span>
        </h2>
    </div>

    <div class="lg:col-span-8 space-y-6">
        <blockquote class="text-xl sm:text-2xl font-bold tracking-tight text-[#141413] dark:text-stone-100 leading-snug border-l-2 border-lime-600 dark:border-lime-400 pl-5">
            "Saya percaya bahwa teknologi yang hebat adalah teknologi yang bisa menyederhanakan hidup manusia."
        </blockquote>

        <div class="text-stone-600 dark:text-stone-400 text-base sm:text-lg leading-relaxed whitespace-pre-line">
            {{ $biografi }}
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2 font-mono text-xs">
            <a href="https://github.com/Nidzom1505" target="_blank" rel="noopener"
                class="px-3.5 py-2 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-stone-700 dark:text-stone-300 hover:border-lime-600 dark:hover:border-lime-400 hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                GitHub ↗
            </a>
            <a href="https://www.linkedin.com/in/nidzooom15/" target="_blank" rel="noopener"
                class="px-3.5 py-2 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-stone-700 dark:text-stone-300 hover:border-lime-600 dark:hover:border-lime-400 hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                LinkedIn ↗
            </a>
            <a href="https://www.instagram.com/mni_15/" target="_blank" rel="noopener"
                class="px-3.5 py-2 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-stone-700 dark:text-stone-300 hover:border-lime-600 dark:hover:border-lime-400 hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                Instagram ↗
            </a>
            <a href="https://www.youtube.com/@Nidzzz1555" target="_blank" rel="noopener"
                class="px-3.5 py-2 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-stone-700 dark:text-stone-300 hover:border-lime-600 dark:hover:border-lime-400 hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                YouTube ↗
            </a>
            <a href="mailto:muhammadnidzomimtiyaz@gmail.com"
                class="px-3.5 py-2 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-stone-700 dark:text-stone-300 hover:border-lime-600 dark:hover:border-lime-400 hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                Email ↗
            </a>
        </div>
    </div>
</section>
