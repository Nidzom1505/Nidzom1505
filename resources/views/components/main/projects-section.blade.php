@props(['projects'])

<section id="projects" class="py-24 md:py-32 border-b border-stone-200/80 dark:border-[#252825] bg-[#FAFAF7] dark:bg-[#0D0E0D] transition-colors duration-300">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 mb-14">
            <div class="space-y-3">
                <div class="flex items-center gap-3 font-mono text-xs uppercase tracking-[0.2em] text-lime-700 dark:text-lime-400 font-medium">
                    <span>02 / Selected Works</span>
                    <span class="h-px w-10 bg-lime-600/40 dark:bg-lime-400/40"></span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-[-0.03em] text-[#141413] dark:text-[#F4F4F0]">
                    Recent <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">Projects.</span>
                </h2>
                <p class="text-stone-600 dark:text-stone-400 max-w-lg">
                    A curated look at web applications, platforms, and systems built from architecture to deployment.
                </p>
            </div>

            <a href="{{ route('projects') }}"
                class="group inline-flex items-center gap-2 font-mono text-xs uppercase tracking-[0.16em] font-semibold text-[#141413] dark:text-stone-200 hover:text-lime-700 dark:hover:text-lime-400 transition-colors shrink-0">
                <span>View All Archive</span>
                <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @forelse ($projects as $project)
                <x-item.project-item :project="$project" :index="$loop->iteration" />
            @empty
                <div class="md:col-span-2 flex flex-col items-center justify-center p-16 bg-white dark:bg-[#151715] border border-dashed border-stone-300 dark:border-[#252825] rounded-2xl text-center">
                    <p class="font-mono text-xs uppercase tracking-widest text-stone-400 mb-2">Empty Archive</p>
                    <h3 class="text-lg font-bold text-[#141413] dark:text-white">No Projects Found</h3>
                </div>
            @endforelse
        </div>
    </div>
</section>
