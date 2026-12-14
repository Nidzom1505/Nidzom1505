<section id="contact" class="bg-white dark:bg-[#111211] transition-colors duration-300"
    x-data="{
        copied: false,
        copyEmail() {
            navigator.clipboard.writeText('muhammadnidzomimtiyaz@gmail.com');
            this.copied = true;
            setTimeout(() => this.copied = false, 2200);
        }
    }">
    <div class="max-w-6xl mx-auto px-6 pt-24 pb-12 md:pt-32">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-14 pb-20 border-b border-stone-200/80 dark:border-[#252825]">
            {{-- Left headline + direct email --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">
                    <span>03 / Contact</span>
                    <span class="h-px w-10 bg-lime-600/40 dark:bg-lime-400/40"></span>
                </div>

                <h2 class="text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-[-0.035em] leading-[1.05] text-[#141413] dark:text-[#F4F4F0]">
                    Let's build something <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">meaningful.</span>
                </h2>

                <p class="text-stone-600 dark:text-stone-400 text-base md:text-lg max-w-xl leading-relaxed">
                    Open to freelance projects, technical collaborations, and software engineering opportunities. Drop a message anytime.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="mailto:muhammadnidzomimtiyaz@gmail.com"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#141413] dark:bg-lime-400 text-white dark:text-[#141413] text-sm font-semibold hover:bg-lime-700 dark:hover:bg-lime-300 transition-colors">
                        <span>muhammadnidzomimtiyaz@gmail.com</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                        </svg>
                    </a>

                    <button type="button" @click="copyEmail()"
                        class="inline-flex items-center gap-2 px-4 py-3.5 rounded-xl border border-stone-200 dark:border-[#252825] bg-[#FAFAF7] dark:bg-[#151715] text-stone-700 dark:text-stone-300 hover:border-lime-600/50 dark:hover:border-lime-400/50 text-xs font-mono uppercase tracking-wider transition-colors cursor-pointer">
                        <span x-show="!copied">Copy Email</span>
                        <span x-show="copied" class="text-lime-700 dark:text-lime-400" style="display: none;">Copied ✓</span>
                    </button>
                </div>
            </div>

            {{-- Right structured social index --}}
            <div class="lg:col-span-5 lg:pl-8 flex flex-col justify-end">
                <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500 mb-4">Elsewhere</p>
                <div class="divide-y divide-stone-200/80 dark:divide-[#252825] border-y border-stone-200/80 dark:border-[#252825]">
                    @php
                        $socials = [
                            ['name' => 'GitHub', 'handle' => '@Nidzom1505', 'url' => 'https://github.com/Nidzom1505'],
                            ['name' => 'LinkedIn', 'handle' => 'in/nidzooom15', 'url' => 'https://www.linkedin.com/in/nidzooom15/'],
                            ['name' => 'Instagram', 'handle' => '@mni_15', 'url' => 'https://www.instagram.com/mni_15/'],
                            ['name' => 'YouTube', 'handle' => '@Nidzzz1555', 'url' => 'https://www.youtube.com/@Nidzzz1555'],
                            ['name' => 'Strava', 'handle' => 'Athlete Profile', 'url' => 'https://www.strava.com/athletes/104259622'],
                        ];
                    @endphp
                    @foreach($socials as $social)
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener"
                        class="group py-3.5 flex items-center justify-between text-sm transition-colors">
                        <span class="font-semibold text-[#141413] dark:text-stone-100 group-hover:text-lime-700 dark:group-hover:text-lime-400 transition-colors">
                            {{ $social['name'] }}
                        </span>
                        <span class="flex items-center gap-2 font-mono text-xs text-stone-500 dark:text-stone-400">
                            <span>{{ $social['handle'] }}</span>
                            <span class="transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 text-stone-400 group-hover:text-lime-600 dark:group-hover:text-lime-400">↗</span>
                        </span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Minimal Footer --}}
        <footer class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500 dark:text-stone-500 font-mono">
            <p>© {{ date('Y') }} Muhammad Nidzom Imtiyaz</p>
            <p>Surabaya, ID · Laravel &amp; Tailwind CSS</p>
        </footer>
    </div>
</section>
