<x-layout.base-layout>
    <x-layout.header />

    <main id="main-content" class="flex-grow">
        <x-main.home-section />
        <x-main.about-section :tahun="$data['pengalaman']" :total_project="$data['total_project']" />
        <x-main.projects-section :projects="$data['recent_projects']" />
        <x-main.contact-section />
    </main>
</x-layout.base-layout>
