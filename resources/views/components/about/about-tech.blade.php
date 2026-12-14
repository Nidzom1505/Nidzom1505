@props(['tech_stack', 'expertises'])

<section class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 pb-20 border-b border-stone-200/80 dark:border-[#252825]">
    {{-- Left Expertise Column --}}
    <div class="lg:col-span-5 space-y-6">
        <div class="space-y-2">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">02 / Capabilities</p>
            <h2 class="text-3xl font-extrabold tracking-tight text-[#141413] dark:text-[#F4F4F0]">
                Systems <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">Thinker.</span>
            </h2>
            <p class="text-stone-600 dark:text-stone-400 text-sm leading-relaxed">
                Bridging the gap between technical architecture and organizational needs.
            </p>
        </div>

        <div class="space-y-3">
            @foreach($expertises as $item)
            <div class="p-5 bg-white dark:bg-[#151715] rounded-xl border border-stone-200/90 dark:border-[#252825] hover:border-lime-600/50 dark:hover:border-lime-400/50 transition-colors">
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <h3 class="text-sm font-bold text-[#141413] dark:text-stone-100">
                        {{ $item['title'] }}
                    </h3>
                    <span class="font-mono text-[11px] text-stone-400">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
                <p class="text-xs text-stone-500 dark:text-stone-400 leading-relaxed">
                    {{ $item['desc'] }}
                </p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Right Tech Stack Column --}}
    <div class="lg:col-span-7 space-y-10">
        @foreach($tech_stack as $category => $skills)
        <div class="space-y-4">
            <h3 class="font-mono text-xs uppercase tracking-[0.18em] text-stone-500 dark:text-stone-400 font-semibold flex items-center gap-3">
                <span>{{ $category }}</span>
                <span class="h-px flex-1 bg-stone-200/80 dark:bg-[#252825]"></span>
            </h3>

            <div class="flex flex-wrap gap-2.5">
                @foreach($skills as $tech)
                <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-white dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825] hover:border-lime-600/50 dark:hover:border-lime-400/50 transition-colors">
                    <img src="{{ $tech->icon_url }}"
                        class="w-5 h-5 object-contain"
                        alt="{{ $tech->name }}"
                        loading="lazy">
                    <span class="text-xs font-semibold text-[#141413] dark:text-stone-200">
                        {{ $tech->name }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>
