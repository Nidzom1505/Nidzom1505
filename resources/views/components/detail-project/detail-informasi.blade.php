@props(['tahun', 'duration' => null, 'jenis', 'kontribusi' => null, 'konteks' => null, 'client' => null, 'teamMembers' => null, 'tech' => null])

<div class="space-y-6">
    {{-- Project Specification Card --}}
    <div class="bg-white dark:bg-[#151715] rounded-2xl border border-stone-200/90 dark:border-[#252825] p-6 space-y-6">
        <div class="pb-4 border-b border-stone-100 dark:border-[#252825]">
            <h4 class="font-mono text-xs uppercase tracking-[0.18em] text-stone-500 dark:text-stone-400 font-semibold">
                Project Specification
            </h4>
        </div>

        <dl class="divide-y divide-stone-100 dark:divide-[#252825] text-sm">
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-stone-500 dark:text-stone-400">Year</dt>
                <dd class="font-mono font-semibold text-[#141413] dark:text-stone-100">{{ $tahun }}</dd>
            </div>

            @if($duration)
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-stone-500 dark:text-stone-400">Duration</dt>
                <dd class="font-semibold text-[#141413] dark:text-stone-100 text-right">{{ $duration }}</dd>
            </div>
            @endif

            <div class="py-3 flex justify-between gap-4">
                <dt class="text-stone-500 dark:text-stone-400">Category</dt>
                <dd class="font-semibold text-[#141413] dark:text-stone-100 text-right">{{ $jenis }}</dd>
            </div>

            @if($kontribusi)
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-stone-500 dark:text-stone-400">My Role</dt>
                <dd class="font-semibold text-[#141413] dark:text-stone-100 text-right">{{ $kontribusi }}</dd>
            </div>
            @endif

            @if($konteks)
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-stone-500 dark:text-stone-400">Context</dt>
                <dd class="font-semibold text-[#141413] dark:text-stone-100 text-right">{{ $konteks }}</dd>
            </div>
            @endif

            @if($client)
            <div class="py-3 flex justify-between gap-4">
                <dt class="text-stone-500 dark:text-stone-400">Client / Instansi</dt>
                <dd class="font-semibold text-[#141413] dark:text-stone-100 text-right">{{ $client }}</dd>
            </div>
            @endif
        </dl>

        <div class="pt-4 border-t border-stone-100 dark:border-[#252825] space-y-3">
            <p class="font-mono text-[11px] uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500">Tech Stack</p>
            <div class="flex flex-wrap gap-2">
                @if(!empty($tech))
                    @foreach($tech as $tool)
                        <x-detail-project.tech-badge :name="$tool" />
                    @endforeach
                @else
                    <span class="text-stone-400 text-xs font-mono">Not specified</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Team / Collaborators Card (Auto-shown only for Team Projects) --}}
    @if(!empty($teamMembers) && is_array($teamMembers))
    <div class="bg-white dark:bg-[#151715] rounded-2xl border border-stone-200/90 dark:border-[#252825] p-6 space-y-4">
        <div class="pb-3 border-b border-stone-100 dark:border-[#252825] flex items-center justify-between">
            <h4 class="font-mono text-xs uppercase tracking-[0.18em] text-stone-500 dark:text-stone-400 font-semibold">
                Team &amp; Collaborators
            </h4>
            <span class="font-mono text-[11px] text-lime-700 dark:text-lime-400 font-semibold">
                {{ count($teamMembers) }}
            </span>
        </div>

        <ul class="divide-y divide-stone-100 dark:divide-[#252825]">
            @foreach($teamMembers as $member)
            @php
                $memberName = $member['name'] ?? '';
                $memberRole = $member['role'] ?? '';
                $memberLink = $member['link'] ?? '';
                $initials = collect(explode(' ', trim($memberName)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
                    ->implode('');
            @endphp
            <li class="py-3 first:pt-1 last:pb-0 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-8 h-8 rounded-lg bg-[#FAFAF7] dark:bg-[#0D0E0D] border border-stone-200/90 dark:border-[#252825] flex items-center justify-center font-mono text-[11px] font-bold text-stone-600 dark:text-stone-300 shrink-0">
                        {{ $initials ?: '?' }}
                    </span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-[#141413] dark:text-stone-100 truncate">
                            {{ $memberName }}
                        </p>
                        @if($memberRole)
                        <p class="text-xs text-stone-500 dark:text-stone-400 truncate">
                            {{ $memberRole }}
                        </p>
                        @endif
                    </div>
                </div>

                @if($memberLink)
                <a href="{{ $memberLink }}" target="_blank" rel="noopener"
                    class="text-stone-400 hover:text-lime-700 dark:hover:text-lime-400 font-mono text-xs shrink-0 transition-colors"
                    title="Profile {{ $memberName }}">
                    ↗
                </a>
                @endif
            </li>
            @endforeach
        </ul>
    </div>
    @endif
</div>
