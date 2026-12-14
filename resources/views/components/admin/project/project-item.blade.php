@props(['project'])

<div class="bg-white p-4 rounded-[2.5rem] border {{ $project->is_visible ? 'border-slate-100' : 'border-amber-200 bg-amber-50/30' }} shadow-sm hover:shadow-md transition-all group">
    <div class="flex flex-col md:flex-row items-center gap-6">
        <div class="relative w-full md:w-48 aspect-[16/10] rounded-[1.5rem] overflow-hidden bg-slate-100 shrink-0 {{ $project->is_visible ? '' : 'opacity-60 grayscale' }}">
            <img src="{{ $project->image_url }}" class="w-full h-full object-cover" alt="{{ $project->nama_project }}">
        </div>

        <div class="flex-1 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 bg-slate-100 rounded-full text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ $project->jenis }}</span>
                <span class="text-xs font-bold text-slate-400">{{ $project->tahun }}</span>
                @if($project->is_visible)
                <span class="px-2.5 py-0.5 bg-lime-100 text-lime-700 rounded-full text-[10px] font-black uppercase tracking-wider">Public</span>
                @else
                <span class="px-2.5 py-0.5 bg-amber-100 text-amber-700 rounded-full text-[10px] font-black uppercase tracking-wider">Hidden</span>
                @endif
            </div>
            <h3 class="text-xl font-black text-slate-900 {{ $project->is_visible ? '' : 'text-slate-500' }}">{{ $project->nama_project }}</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($project->tech_stack ?? [] as $tech)
                <span class="text-[10px] font-bold text-slate-500 bg-slate-50 px-2 py-0.5 rounded-md">#{{ $tech }}</span>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-2 pr-2">
            {{-- 1-Click Show / Hide Toggle --}}
            <form action="{{ route('project.toggleVisibility', $project) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                    title="{{ $project->is_visible ? 'Hide from public' : 'Show on public' }}"
                    class="p-3 rounded-2xl transition-all cursor-pointer {{ $project->is_visible ? 'bg-slate-50 text-slate-500 hover:text-amber-600 hover:bg-amber-50' : 'bg-amber-100 text-amber-700 hover:bg-lime-100 hover:text-lime-700' }}">
                    @if($project->is_visible)
                    {{-- Eye icon (currently visible) --}}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    @else
                    {{-- Eye-slash icon (currently hidden) --}}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                    @endif
                </button>
            </form>

            {{-- Preview Link --}}
            <a href="{{ route('project.detail', $project) }}" target="_blank" title="Preview detail page"
                class="p-3 bg-slate-50 text-slate-400 hover:text-lime-600 hover:bg-lime-50 rounded-2xl transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
            </a>

            <button @click="$dispatch('open-modal', { name: 'edit-project-{{ $project->id }}' })"
                title="Edit project"
                class="p-3 bg-slate-50 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-2xl transition-all cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <form action="{{ route('project.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?')">
                @csrf @method('DELETE')
                <button title="Delete project" class="p-3 bg-slate-50 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-2xl transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>
