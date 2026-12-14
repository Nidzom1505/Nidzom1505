@props(['name', 'title'])

<div x-data="{ show: false }"
    x-show="show"
    x-on:open-modal.window="if ($event.detail.name === '{{ $name }}') show = true"
    x-on:close-modal.window="show = false"
    x-on:keydown.escape.window="show = false"
    style="display: none;"
    class="fixed inset-0 z-[60] flex items-center justify-center p-4">

    {{-- Click backdrop to close --}}
    <div @click="show = false" class="fixed inset-0 bg-black/60 backdrop-blur-xs transition-opacity"></div>

    <div @click.stop
        class="relative z-10 bg-white w-full max-w-3xl max-h-[90vh] flex flex-col rounded-2xl shadow-2xl border border-stone-200 overflow-hidden">
        {{-- Sticky Modal Header --}}
        <div class="px-6 sm:px-8 py-5 border-b border-stone-100 flex justify-between items-center bg-[#FAFAF7] shrink-0">
            <h3 class="text-lg font-extrabold text-[#141413] tracking-tight">{{ $title }}</h3>
            <button type="button" @click="show = false" aria-label="Close modal"
                class="w-8 h-8 rounded-lg flex items-center justify-center text-stone-400 hover:text-[#141413] hover:bg-stone-200/60 transition-colors cursor-pointer">
                ✕
            </button>
        </div>

        {{-- Scrollable Modal Body --}}
        <div class="p-6 sm:p-8 overflow-y-auto">
            {{ $slot }}
        </div>
    </div>
</div>
