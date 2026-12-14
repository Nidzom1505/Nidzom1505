<x-layout.base-layout :title="$project->nama_project . ' — Muhammad Nidzom Imtiyaz'">
    <x-layout.header />

    @php
        $teamCount = is_array($project->team_members) ? count($project->team_members) : 0;
        $status = $project->status ?: 'Completed';
    @endphp

    <main class="flex-grow max-w-6xl mx-auto w-full py-12 md:py-16 px-6">
        {{-- Top Breadcrumb / Back Row --}}
        <div class="flex flex-wrap items-center justify-between gap-4 pb-8 mb-10 border-b border-stone-200/80 dark:border-[#252825]">
            <a href="{{ route('projects') }}"
                class="group inline-flex items-center gap-2 text-sm font-medium text-stone-600 dark:text-stone-400 hover:text-[#141413] dark:hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 transition-transform group-hover:-translate-x-1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>All Projects</span>
            </a>

            <div class="flex flex-wrap items-center gap-2">
                @if(!$project->is_visible)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-amber-50 dark:bg-amber-400/10 border border-amber-300/80 dark:border-amber-400/30 font-mono text-[11px] uppercase tracking-wider font-semibold text-amber-800 dark:text-amber-300">
                    Hidden · Admin Preview
                </span>
                @endif

                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md bg-stone-100 dark:bg-[#151715] border border-stone-200/80 dark:border-[#252825] font-mono text-[11px] uppercase tracking-wider font-medium text-stone-700 dark:text-stone-300">
                    @if($teamCount > 0)
                        Team · {{ $teamCount }} {{ Str::plural('Member', $teamCount) }}
                    @else
                        Solo Project
                    @endif
                </span>

                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-lime-50 dark:bg-lime-400/10 border border-lime-200/80 dark:border-lime-400/20 font-mono text-[11px] uppercase tracking-wider font-medium text-lime-800 dark:text-lime-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-lime-600 dark:bg-lime-400"></span>
                    {{ $status }}
                </span>
            </div>
        </div>

        <x-detail-project.detail-header
            :nama="$project->nama_project"
            :tagline="$project->tagline"
            :linkProject="$project->link_project" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <x-detail-project.detail-main
                :image="$project->image_url"
                :nama="$project->nama_project"
                :tantangan="$project->tantangan"
                :solusi="$project->solusi"
                :deskripsi="$project->deskripsi"
                :keyFeatures="$project->key_features"
                :impact="$project->impact"
                :screenshots="$project->screenshots" />

            <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-6">
                <x-detail-project.detail-informasi
                    :tahun="$project->tahun"
                    :duration="$project->duration"
                    :jenis="$project->jenis"
                    :kontribusi="$project->kontribusi"
                    :konteks="$project->konteks"
                    :client="$project->client"
                    :teamMembers="$project->team_members"
                    :tech="$project->tech_stack" />

                @if($project->link_github)
                <x-detail-project.detail-github :linkGithub="$project->link_github" />
                @endif
            </aside>
        </div>

        {{-- Previous / Next Project Navigation --}}
        @if($prevProject || $nextProject)
        <nav class="mt-20 pt-10 border-t border-stone-200/80 dark:border-[#252825] grid grid-cols-1 sm:grid-cols-2 gap-4">
            @if($prevProject)
            <a href="{{ route('project.detail', $prevProject) }}"
                class="group p-5 rounded-2xl bg-white dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825] hover:border-lime-600/50 dark:hover:border-lime-400/50 transition-colors">
                <span class="block font-mono text-[11px] uppercase tracking-[0.16em] text-stone-400 mb-1">← Previous Project</span>
                <span class="text-base font-bold text-[#141413] dark:text-[#F4F4F0] group-hover:text-lime-700 dark:group-hover:text-lime-400 transition-colors">
                    {{ $prevProject->nama_project }}
                </span>
            </a>
            @else
            <div></div>
            @endif

            @if($nextProject)
            <a href="{{ route('project.detail', $nextProject) }}"
                class="group p-5 rounded-2xl bg-white dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825] hover:border-lime-600/50 dark:hover:border-lime-400/50 transition-colors text-left sm:text-right">
                <span class="block font-mono text-[11px] uppercase tracking-[0.16em] text-stone-400 mb-1">Next Project →</span>
                <span class="text-base font-bold text-[#141413] dark:text-[#F4F4F0] group-hover:text-lime-700 dark:group-hover:text-lime-400 transition-colors">
                    {{ $nextProject->nama_project }}
                </span>
            </a>
            @endif
        </nav>
        @endif
    </main>
</x-layout.base-layout>
