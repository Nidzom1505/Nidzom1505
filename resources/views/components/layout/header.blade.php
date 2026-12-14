<header
    x-data="{
        open: false,
        dark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        }
    }"
    class="sticky top-0 z-50 w-full bg-[#FAFAF7]/85 dark:bg-[#0D0E0D]/85 backdrop-blur-md border-b border-stone-200/80 dark:border-[#252825] transition-colors duration-300">

    <nav class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        {{-- Brand --}}
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <img src="{{ asset('assets/LogoResize.png') }}"
                alt="Nidzom Logo"
                class="h-8 w-auto object-contain dark:brightness-0 dark:invert transition-transform duration-300 group-hover:scale-105">
            <span class="hidden sm:inline-block font-mono text-[11px] uppercase tracking-[0.18em] text-stone-400 dark:text-stone-500 border-l border-stone-200 dark:border-[#252825] pl-3">
                Portfolio
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <ul class="hidden md:flex items-center gap-1 text-[13px] font-medium text-stone-600 dark:text-stone-400">
            <li>
                <a href="{{ route('dashboard') }}#home"
                    class="px-3.5 py-2 rounded-lg hover:text-[#141413] dark:hover:text-white hover:bg-stone-200/50 dark:hover:bg-white/5 transition-colors {{ request()->routeIs('dashboard') ? 'text-[#141413] dark:text-white font-semibold' : '' }}">
                    Home
                </a>
            </li>
            <li>
                <a href="{{ route('about') }}"
                    class="px-3.5 py-2 rounded-lg hover:text-[#141413] dark:hover:text-white hover:bg-stone-200/50 dark:hover:bg-white/5 transition-colors {{ request()->routeIs('about') ? 'text-[#141413] dark:text-white font-semibold' : '' }}">
                    About
                </a>
            </li>
            <li>
                <a href="{{ route('projects') }}"
                    class="px-3.5 py-2 rounded-lg hover:text-[#141413] dark:hover:text-white hover:bg-stone-200/50 dark:hover:bg-white/5 transition-colors {{ request()->routeIs('projects') || request()->routeIs('project.detail') ? 'text-[#141413] dark:text-white font-semibold' : '' }}">
                    Projects
                </a>
            </li>
            <li>
                <a href="{{ route('dashboard') }}#contact"
                    class="px-3.5 py-2 rounded-lg hover:text-[#141413] dark:hover:text-white hover:bg-stone-200/50 dark:hover:bg-white/5 transition-colors">
                    Contact
                </a>
            </li>
        </ul>

        {{-- Actions: Theme Toggle + Mobile Menu --}}
        <div class="flex items-center gap-2">
            <button
                @click="toggleTheme()"
                type="button"
                aria-label="Toggle color theme"
                class="w-9 h-9 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-stone-600 dark:text-stone-300 hover:border-lime-600/50 dark:hover:border-lime-400/50 hover:text-[#141413] dark:hover:text-lime-400 flex items-center justify-center transition-all cursor-pointer">
                {{-- Sun icon (shown in dark mode) --}}
                <svg x-show="dark" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
                {{-- Moon icon (shown in light mode) --}}
                <svg x-show="!dark" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
            </button>

            <a href="mailto:muhammadnidzomimtiyaz@gmail.com"
                class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#141413] dark:bg-lime-400 text-white dark:text-[#141413] text-xs font-semibold hover:bg-lime-700 dark:hover:bg-lime-300 transition-colors">
                <span>Email</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                </svg>
            </a>

            <button
                @click="open = !open"
                type="button"
                aria-label="Open Navigation Menu"
                class="md:hidden w-9 h-9 rounded-lg border border-stone-200 dark:border-[#252825] bg-white dark:bg-[#151715] text-stone-700 dark:text-stone-300 flex items-center justify-center transition-colors">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h10" />
                </svg>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile Dropdown --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.away="open = false"
        class="md:hidden border-t border-stone-200/80 dark:border-[#252825] bg-[#FAFAF7] dark:bg-[#0D0E0D] px-6 py-4"
        style="display: none;">
        <ul class="flex flex-col gap-1 text-sm font-medium text-stone-700 dark:text-stone-300">
            <li><a href="{{ route('dashboard') }}#home" @click="open = false" class="block py-2.5 px-3 rounded-lg hover:bg-stone-200/60 dark:hover:bg-white/5">Home</a></li>
            <li><a href="{{ route('about') }}" @click="open = false" class="block py-2.5 px-3 rounded-lg hover:bg-stone-200/60 dark:hover:bg-white/5">About</a></li>
            <li><a href="{{ route('projects') }}" @click="open = false" class="block py-2.5 px-3 rounded-lg hover:bg-stone-200/60 dark:hover:bg-white/5">Projects</a></li>
            <li><a href="{{ route('dashboard') }}#contact" @click="open = false" class="block py-2.5 px-3 rounded-lg hover:bg-stone-200/60 dark:hover:bg-white/5">Contact</a></li>
        </ul>
    </div>
</header>
