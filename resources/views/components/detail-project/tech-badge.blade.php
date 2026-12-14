@props(['name'])

<span {{ $attributes->merge(['class' => 'px-3 py-1.5 bg-[#FAFAF7] dark:bg-[#0D0E0D] border border-stone-200/90 dark:border-[#252825] rounded-lg font-mono text-[11px] font-medium text-stone-700 dark:text-stone-300']) }}>
    {{ $name }}
</span>
