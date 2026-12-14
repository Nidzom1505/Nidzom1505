<x-layout.base-layout title="Admin — Muhammad Nidzom Imtiyaz">
    <div class="flex min-h-screen bg-[#FAFAF7] text-[#141413]" x-data="{ sidebarOpen: false }">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/50 backdrop-blur-xs lg:hidden"
            style="display: none;"></div>

        <x-admin.side-bar.side-bar />

        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 flex items-center justify-between h-16 px-6 bg-[#FAFAF7]/90 backdrop-blur-md border-b border-stone-200/80 lg:hidden">
                <button @click="sidebarOpen = !sidebarOpen" type="button" aria-label="Toggle sidebar"
                    class="p-2 rounded-lg border border-stone-200 bg-white text-stone-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
                <span class="font-mono text-xs font-bold uppercase tracking-[0.2em] text-[#141413]">Admin Panel</span>
                <a href="/" target="_blank" class="font-mono text-xs text-lime-700 font-semibold">Site ↗</a>
            </header>

            <main class="flex-1 p-6 md:p-8 lg:p-10 max-w-6xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
</x-layout.base-layout>
