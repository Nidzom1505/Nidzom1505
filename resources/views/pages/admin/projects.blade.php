<x-admin.admin-layout>
    <div class="space-y-6" x-data="{}">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-[#141413] tracking-tight">Project Showcase</h2>
                <p class="text-stone-500 text-sm">Manage, hide/show, and showcase your best work.</p>
            </div>
            <button @click="$dispatch('open-modal', { name: 'add-project' })"
                class="px-5 py-3 bg-lime-400 rounded-xl text-sm font-bold text-[#141413] hover:bg-lime-300 transition-colors cursor-pointer shrink-0">
                + Add New Project
            </button>
        </div>

        @if(session('success'))
        <div class="p-4 bg-lime-50 text-lime-800 rounded-xl font-semibold text-sm border border-lime-200">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="p-4 bg-rose-50 text-rose-700 rounded-xl text-sm border border-rose-200 space-y-1">
            <p class="font-bold">Periksa kembali input kamu:</p>
            <ul class="list-disc list-inside text-xs">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 gap-4">
            @foreach($projects as $project)
            <x-admin.project.project-item :project="$project" />

            <x-admin.modal name="edit-project-{{ $project->id }}" title="Edit Project">
                <x-admin.project.form
                    :project="$project"
                    :action="route('project.update', $project)"
                    :skills="$skills"
                    method="PUT" />
            </x-admin.modal>
            @endforeach
        </div>
    </div>

    <x-admin.modal name="add-project" title="Create New Project">
        <x-admin.project.form :action="route('project.store')" :skills="$skills" />
    </x-admin.modal>
</x-admin.admin-layout>
