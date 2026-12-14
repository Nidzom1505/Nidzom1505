<x-layout.base-layout title="About — Muhammad Nidzom Imtiyaz">
    <x-layout.header />

    <main class="flex-grow max-w-6xl mx-auto w-full px-6 py-16 md:py-24 space-y-24 md:space-y-32">
        {{-- Hero Spread --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start pb-20 border-b border-stone-200/80 dark:border-[#252825]">
            <x-about.about-judul
                :nama="$profile->nickname"
                :tagline="$profile->biografi_pendek"
                :tahun="$tahun"
                :total="$total_project"
                :link_cv="$profile->resume_link" />

            <div class="lg:col-span-5">
                <figure class="space-y-3">
                    <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-stone-100 dark:bg-[#151715] border border-stone-200/90 dark:border-[#252825]">
                        <img src="{{ $profile->foto_profil }}"
                            class="w-full h-full object-cover transition-transform duration-700 hover:scale-[1.03]"
                            alt="Profile {{ $profile->nickname }}">
                    </div>
                    <figcaption class="flex items-center justify-between font-mono text-[11px] uppercase tracking-[0.16em] text-stone-400 dark:text-stone-500">
                        <span>{{ $profile->nickname }}</span>
                        <span>Surabaya, ID</span>
                    </figcaption>
                </figure>
            </div>
        </section>

        <x-about.about-content :biografi="$profile->biografi_lengkap" />

        <x-about.about-tech :tech_stack="$tech_stack" :expertises="$expertises" />

        <x-about.about-experiences :pengalaman="$experiences" />

        <x-about.about-footer />
    </main>
</x-layout.base-layout>
