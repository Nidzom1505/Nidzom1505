@props(['image', 'nama', 'tantangan' => null, 'solusi' => null, 'deskripsi', 'keyFeatures' => null, 'impact' => null, 'screenshots' => null])

<div class="lg:col-span-8 space-y-12"
    x-data="{ lightbox: null }"
    @keydown.escape.window="lightbox = null">

    {{-- Cover Image (click to zoom) --}}
    <div class="group relative overflow-hidden rounded-2xl bg-stone-100 dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825] cursor-zoom-in"
        @click="lightbox = '{{ $image }}'">
        <img src="{{ $image }}"
            alt="{{ $nama }}"
            class="w-full object-cover transition-transform duration-500 group-hover:scale-[1.01]">
        <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-md bg-white/90 dark:bg-[#0D0E0D]/85 backdrop-blur-sm border border-stone-200/80 dark:border-[#252825] font-mono text-[10px] uppercase tracking-wider text-stone-600 dark:text-stone-300 opacity-0 group-hover:opacity-100 transition-opacity">
            Click to zoom
        </span>
    </div>

    {{-- Overview --}}
    <div class="space-y-4">
        <h2 class="font-mono text-xs uppercase tracking-[0.18em] text-lime-700 dark:text-lime-400 font-semibold">
            01 / Project Overview
        </h2>
        <p class="text-stone-700 dark:text-stone-300 text-base sm:text-lg leading-relaxed whitespace-pre-line">
            {{ $deskripsi }}
        </p>
    </div>

    {{-- Challenge & Solution --}}
    @if($tantangan || $solusi)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @if($tantangan)
        <div class="p-6 rounded-2xl bg-white dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825] space-y-3">
            <h3 class="font-mono text-xs uppercase tracking-[0.18em] text-stone-500 dark:text-stone-400 font-semibold">
                The Challenge
            </h3>
            <p class="text-stone-700 dark:text-stone-300 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                {{ $tantangan }}
            </p>
        </div>
        @endif

        @if($solusi)
        <div class="p-6 rounded-2xl bg-white dark:bg-[#151715] border border-lime-600/35 dark:border-lime-400/25 space-y-3">
            <h3 class="font-mono text-xs uppercase tracking-[0.18em] text-lime-700 dark:text-lime-400 font-semibold">
                The Solution
            </h3>
            <p class="text-stone-700 dark:text-stone-300 text-sm sm:text-base leading-relaxed whitespace-pre-line">
                {{ $solusi }}
            </p>
        </div>
        @endif
    </div>
    @endif

    {{-- Key Features --}}
    @if(!empty($keyFeatures) && is_array($keyFeatures))
    <div class="space-y-5">
        <h2 class="font-mono text-xs uppercase tracking-[0.18em] text-lime-700 dark:text-lime-400 font-semibold">
            02 / Key Features
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($keyFeatures as $feature)
            <div class="flex items-start gap-3 p-4 rounded-xl bg-white dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825]">
                <span class="font-mono text-[11px] font-semibold text-lime-700 dark:text-lime-400 pt-0.5 shrink-0">
                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                </span>
                <p class="text-sm text-[#141413] dark:text-stone-200 leading-relaxed">
                    {{ $feature }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Impact / Result --}}
    @if($impact)
    <div class="p-6 sm:p-7 rounded-2xl bg-lime-50/70 dark:bg-lime-400/5 border border-lime-200/90 dark:border-lime-400/20 space-y-3">
        <h2 class="font-mono text-xs uppercase tracking-[0.18em] text-lime-800 dark:text-lime-400 font-semibold">
            Impact &amp; Outcome
        </h2>
        <p class="text-[#141413] dark:text-stone-200 text-sm sm:text-base leading-relaxed whitespace-pre-line">
            {{ $impact }}
        </p>
    </div>
    @endif

    {{-- Screenshots --}}
    @if(!empty($screenshots) && is_array($screenshots))
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="font-mono text-xs uppercase tracking-[0.18em] text-stone-500 dark:text-stone-400 font-semibold">
                Interface Gallery
            </h2>
            <span class="font-mono text-[11px] text-stone-400">Click image to enlarge</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($screenshots as $shot)
            <button type="button" @click="lightbox = '{{ $shot }}'"
                class="group rounded-xl overflow-hidden bg-stone-100 dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825] aspect-video cursor-zoom-in text-left">
                <img src="{{ $shot }}"
                    alt="{{ $nama }} screenshot {{ $loop->iteration }}"
                    loading="lazy"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
            </button>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Lightbox Modal --}}
    <div x-show="lightbox"
        x-transition.opacity.duration.200ms
        @click="lightbox = null"
        class="fixed inset-0 z-[100] bg-black/85 backdrop-blur-sm flex items-center justify-center p-4 sm:p-8"
        style="display: none;">
        <button type="button" @click="lightbox = null"
            aria-label="Close preview"
            class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors cursor-pointer">
            ✕
        </button>
        <img :src="lightbox" @click.stop alt="Enlarged preview"
            class="max-w-full max-h-[88vh] rounded-xl border border-white/10 shadow-2xl object-contain">
    </div>
</div>
