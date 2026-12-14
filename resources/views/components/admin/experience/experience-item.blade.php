@props(['experience', 'index' => 1, 'isFirst' => false, 'isLast' => false])

<div class="p-6 bg-white border border-slate-100 rounded-[2rem] shadow-sm hover:shadow-md transition-all group">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-4">
            <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 font-mono text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                {{ str_pad($index, 2, '0', STR_PAD_LEFT) }}
            </span>

            <div class="space-y-1">
                <h4 class="font-black text-slate-900 tracking-tight">{{ $experience->posisi }}</h4>
                <p class="text-xs font-bold text-lime-600 uppercase tracking-widest">{{ $experience->instansi }}</p>
                <p class="text-xs text-slate-400 font-medium">{{ $experience->period }}</p>
            </div>
        </div>

        <div class="flex items-center gap-1.5 shrink-0">
            {{-- Move Up --}}
            <form action="{{ route('experience.move', [$experience->id, 'up']) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" @disabled($isFirst) title="Geser ke atas"
                    class="p-2.5 rounded-xl transition-colors {{ $isFirst ? 'text-slate-200 cursor-not-allowed' : 'bg-slate-50 text-slate-500 hover:bg-lime-100 hover:text-lime-700 cursor-pointer' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                    </svg>
                </button>
            </form>

            {{-- Move Down --}}
            <form action="{{ route('experience.move', [$experience->id, 'down']) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" @disabled($isLast) title="Geser ke bawah"
                    class="p-2.5 rounded-xl transition-colors {{ $isLast ? 'text-slate-200 cursor-not-allowed' : 'bg-slate-50 text-slate-500 hover:bg-lime-100 hover:text-lime-700 cursor-pointer' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </form>

            <div class="w-px h-5 bg-slate-200 mx-1"></div>

            {{-- Edit --}}
            <button @click="$dispatch('open-modal', { name: 'edit-experience-{{ $experience->id }}' })"
                title="Edit experience"
                class="p-2.5 bg-slate-50 text-blue-500 hover:bg-blue-50 rounded-xl transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            {{-- Delete --}}
            <form action="{{ route('experience.destroy', $experience->id) }}" method="POST" onsubmit="return confirm('Hapus pengalaman ini?')">
                @csrf @method('DELETE')
                <button type="submit" title="Delete experience"
                    class="p-2.5 bg-slate-50 text-red-400 hover:bg-red-50 hover:text-red-600 rounded-xl transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>
