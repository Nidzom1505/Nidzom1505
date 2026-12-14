@props(['pengalaman'])

<section class="space-y-10 pb-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-2">
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">03 / Timeline</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#141413] dark:text-[#F4F4F0]">
                Professional <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">Journey.</span>
            </h2>
        </div>
        <p class="font-mono text-xs text-stone-400 uppercase tracking-widest">
            {{ count($pengalaman) }} {{ Str::plural('Entry', count($pengalaman)) }}
        </p>
    </div>

    <div class="divide-y divide-stone-200/80 dark:divide-[#252825] border-y border-stone-200/80 dark:border-[#252825]">
        @foreach($pengalaman as $exp)
        <div class="py-8 grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-8 items-start">
            <div class="md:col-span-3">
                <span class="inline-block font-mono text-xs font-semibold uppercase tracking-wider text-lime-700 dark:text-lime-400">
                    {{ $exp->period }}
                </span>
            </div>

            <div class="md:col-span-9 space-y-2">
                <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                    <h3 class="text-lg sm:text-xl font-bold text-[#141413] dark:text-[#F4F4F0]">
                        {{ $exp->posisi }}
                    </h3>
                    <span class="text-sm font-medium text-stone-500 dark:text-stone-400">
                        {{ $exp->instansi }}
                    </span>
                </div>
                <p class="text-sm sm:text-base text-stone-600 dark:text-stone-400 leading-relaxed max-w-2xl">
                    {{ $exp->deskripsi_tugas }}
                </p>
            </div>
        </div>
        @endforeach
    </div>
</section>
