@props(['tahun', 'total_project'])

<section id="about" class="py-24 md:py-32 border-b border-stone-200/80 dark:border-[#252825] bg-white dark:bg-[#111211] transition-colors duration-300">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 lg:gap-16 items-start">
            {{-- Portrait column --}}
            <div class="lg:col-span-5">
                <figure class="space-y-3">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-stone-100 dark:bg-[#191B19] border border-stone-200/80 dark:border-[#252825]">
                        <picture>
                            <source srcset="/assets/3.avif" media="(max-width: 640px)">
                            <source srcset="/assets/3.avif">
                            <img src="/assets/3.avif" alt="Muhammad Nidzom Imtiyaz"
                                class="w-full h-full object-cover object-center transition-transform duration-700 hover:scale-[1.03]">
                        </picture>
                    </div>
                    <figcaption class="flex items-center justify-between font-mono text-[11px] uppercase tracking-[0.16em] text-stone-400 dark:text-stone-500">
                        <span>FIG. 01 — Nidzom Imtiyaz</span>
                        <span>Surabaya, ID</span>
                    </figcaption>
                </figure>
            </div>

            {{-- Editorial narrative column --}}
            <div class="lg:col-span-7 flex flex-col justify-between space-y-8 lg:pt-2">
                <div class="space-y-5">
                    <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">
                        <span>01 / About</span>
                        <span class="h-px w-10 bg-lime-600/40 dark:bg-lime-400/40"></span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-[-0.03em] leading-[1.1] text-[#141413] dark:text-[#F4F4F0]">
                        Bridging business logic and <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">software craft.</span>
                    </h2>

                    <div class="space-y-4 text-stone-600 dark:text-stone-400 text-base md:text-lg leading-relaxed">
                        <p>
                            I'm <strong class="font-semibold text-[#141413] dark:text-stone-100">Muhammad Nidzom Imtiyaz</strong>, an Information Systems student based in Surabaya, Indonesia. I focus on turning complex operational workflows into clear, dependable web applications.
                        </p>
                        <p>
                            Beyond writing code, I care deeply about maintainability, data clarity, and building tools that feel effortless for the people who rely on them every day.
                        </p>
                    </div>
                </div>

                {{-- Clean hairline-divided metrics row --}}
                <div class="grid grid-cols-3 gap-6 py-6 border-y border-stone-200/80 dark:border-[#252825]">
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-stone-400 dark:text-stone-500 mb-1.5">Years Building</p>
                        <p class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#141413] dark:text-white">
                            {{ $tahun }}<span class="text-lime-600 dark:text-lime-400">+</span>
                            <span class="text-xs font-medium text-stone-400 ml-0.5">yrs</span>
                        </p>
                    </div>

                    <div class="border-l border-stone-200/80 dark:border-[#252825] pl-6">
                        <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-stone-400 dark:text-stone-500 mb-1.5">Shipped</p>
                        <p class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#141413] dark:text-white">
                            {{ $total_project }}
                            <span class="text-xs font-medium text-stone-400 ml-0.5">works</span>
                        </p>
                    </div>

                    <div class="border-l border-stone-200/80 dark:border-[#252825] pl-6">
                        <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-stone-400 dark:text-stone-500 mb-1.5">Location</p>
                        <p class="text-base sm:text-lg font-bold tracking-tight text-[#141413] dark:text-white mt-1">Surabaya, ID</p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-wrap items-center gap-6">
                    <a href="{{ route('about') }}"
                        class="group inline-flex items-center gap-2.5 text-sm font-semibold text-[#141413] dark:text-white hover:text-lime-700 dark:hover:text-lime-400 transition-colors">
                        <span class="underline decoration-stone-300 dark:decoration-stone-600 underline-offset-4 group-hover:decoration-lime-600 dark:group-hover:decoration-lime-400 transition-colors">
                            Read full biography &amp; experience
                        </span>
                        <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <a href="#contact"
                        class="text-sm font-medium text-stone-500 dark:text-stone-400 hover:text-[#141413] dark:hover:text-white transition-colors">
                        Get in touch →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
