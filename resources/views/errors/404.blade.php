<x-layout.base-layout title="404 — Page Not Found">
    <x-layout.header />

    <main class="flex-grow flex items-center justify-center px-6 py-24">
        <div class="max-w-md w-full text-center space-y-6">
            <p class="font-mono text-xs uppercase tracking-[0.25em] text-lime-700 dark:text-lime-400 font-semibold">
                Error 404
            </p>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-[#141413] dark:text-[#F4F4F0]">
                Page not <span class="font-serif italic font-normal text-lime-700 dark:text-lime-400">found.</span>
            </h1>
            <p class="text-stone-600 dark:text-stone-400 text-sm sm:text-base leading-relaxed">
                The page you're looking for doesn't exist or may have been moved.
            </p>
            <div class="pt-2">
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#141413] dark:bg-lime-400 text-white dark:text-[#141413] text-sm font-semibold hover:bg-lime-700 dark:hover:bg-lime-300 transition-colors">
                    <span>← Back to Home</span>
                </a>
            </div>
        </div>
    </main>
</x-layout.base-layout>
