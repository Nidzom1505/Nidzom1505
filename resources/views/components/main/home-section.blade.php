<section id="home" class="relative border-b border-stone-200/80 dark:border-[#252825] bg-subtle-grid">
    <div class="max-w-6xl mx-auto px-6 pt-20 pb-24 md:pt-28 md:pb-32">
        {{-- Top editorial metadata bar --}}
        <div class="flex flex-wrap items-center justify-between gap-4 pb-10 mb-12 border-b border-stone-200/80 dark:border-[#252825] font-mono text-[11px] uppercase tracking-[0.18em] text-stone-500 dark:text-stone-400">
            <div class="flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-lime-600 dark:bg-lime-400"></span>
                <span class="text-[#141413] dark:text-stone-200 font-medium">Available for collaboration</span>
            </div>
            <span>Surabaya, Indonesia — UTC+7</span>
        </div>

        {{-- Asymmetric 12-column editorial hero --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-end">
            <div class="lg:col-span-8 space-y-8">
                <p class="font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">
                    Muhammad Nidzom Imtiyaz
                </p>

                <h1 class="text-5xl sm:text-6xl md:text-7xl font-extrabold tracking-[-0.035em] leading-[1.02] text-[#141413] dark:text-[#F4F4F0]">
                    Software Engineer<br>
                    building <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400 tracking-normal">reliable</span><br>
                    web systems.
                </h1>

                <p class="max-w-xl text-base md:text-lg text-stone-600 dark:text-stone-400 leading-relaxed">
                    Information Systems student crafting clean backend architecture, thoughtful interfaces, and practical software designed to solve real organizational problems.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="#projects"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#141413] dark:bg-lime-400 text-white dark:text-[#141413] text-sm font-semibold hover:bg-lime-700 dark:hover:bg-lime-300 transition-colors">
                        <span>Explore Selected Works</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" />
                        </svg>
                    </a>
                    <a href="{{ route('about') }}"
                        class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white dark:bg-[#151715] text-[#141413] dark:text-stone-200 border border-stone-200 dark:border-[#252825] text-sm font-semibold hover:border-stone-400 dark:hover:border-stone-500 transition-colors">
                        <span>About Me</span>
                    </a>
                </div>
            </div>

            {{-- Right architectural spec panel --}}
            <div class="lg:col-span-4">
                <div class="bg-white dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825] rounded-2xl p-6 space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-stone-100 dark:border-[#252825]">
                        <span class="font-mono text-[11px] uppercase tracking-[0.18em] text-stone-400">Profile Spec</span>
                        <span class="font-mono text-[11px] text-lime-700 dark:text-lime-400 font-medium">2026</span>
                    </div>

                    <dl class="space-y-3.5 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500 dark:text-stone-400">Focus</dt>
                            <dd class="font-semibold text-[#141413] dark:text-stone-100 text-right">Full-Stack &amp; Systems</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500 dark:text-stone-400">Core Stack</dt>
                            <dd class="font-mono text-xs font-medium text-[#141413] dark:text-stone-200 text-right">Laravel · Vue · Postgres</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500 dark:text-stone-400">Background</dt>
                            <dd class="font-semibold text-[#141413] dark:text-stone-100 text-right">Information Systems</dd>
                        </div>
                    </dl>

                    <div class="pt-3 border-t border-stone-100 dark:border-[#252825] flex items-center justify-between">
                        <a href="https://github.com/Nidzom1505" target="_blank" rel="noopener"
                            class="font-mono text-xs text-stone-600 dark:text-stone-400 hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                            github.com/Nidzom1505 ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
