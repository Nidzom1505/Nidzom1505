@props(['project' => null, 'action', 'method' => 'POST', 'skills' => []])

@php
    $initialFeatures = old('key_features', $project?->key_features ?? []);
    if (!is_array($initialFeatures)) {
        $initialFeatures = [];
    }

    $initialTeam = old('team_members', $project?->team_members ?? []);
    if (!is_array($initialTeam)) {
        $initialTeam = [];
    }
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6"
    x-data="{
        features: @js(array_values($initialFeatures)),
        team: @js(array_values($initialTeam)),
        addFeature() {
            this.features.push('');
        },
        removeFeature(index) {
            this.features.splice(index, 1);
        },
        addMember() {
            this.team.push({ name: '', role: '', link: '' });
        },
        removeMember(index) {
            this.team.splice(index, 1);
        }
    }">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    {{-- Section 1: Basic Identity --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="space-y-2 md:col-span-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Project Name *</label>
            <input type="text" name="nama_project" value="{{ old('nama_project', $project?->nama_project) }}" required
                placeholder="e.g. Sistem Informasi Inventaris"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Status</label>
            <select name="status"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
                @foreach(['Completed', 'In Progress', 'Maintenance', 'Archived'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $project?->status ?? 'Completed') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="space-y-2">
        <label class="text-xs font-black uppercase tracking-widest text-slate-400">Short Tagline <span class="text-[10px] font-medium lowercase text-slate-400">(1 sentence summary)</span></label>
        <input type="text" name="tagline" value="{{ old('tagline', $project?->tagline) }}"
            placeholder="e.g. Platform manajemen stok dan pelaporan real-time untuk operasional gudang."
            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Category / Jenis *</label>
            <input type="text" name="jenis" value="{{ old('jenis', $project?->jenis) }}" placeholder="Web App, Mobile, IoT" required
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Year *</label>
            <input type="number" name="tahun" value="{{ old('tahun', $project?->tahun ?? date('Y')) }}" required
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Duration</label>
            <input type="text" name="duration" value="{{ old('duration', $project?->duration) }}"
                placeholder="e.g. 3 Bulan / Sep–Nov 2025"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
    </div>

    {{-- Section 2: Context, Client, Role --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Your Role / Contribution</label>
            <input type="text" name="kontribusi" value="{{ old('kontribusi', $project?->kontribusi) }}"
                placeholder="e.g. Full-Stack Developer"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Context</label>
            <input type="text" name="konteks" value="{{ old('konteks', $project?->konteks) }}"
                placeholder="e.g. Tugas Kuliah, Lomba, Freelance"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Client / Instansi</label>
            <input type="text" name="client" value="{{ old('client', $project?->client) }}"
                placeholder="e.g. PT ABC / Universitas X"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
    </div>

    {{-- Section 3: Team Members (Dynamic Repeater) --}}
    <div class="p-5 bg-slate-50/80 border border-slate-200/80 rounded-2xl space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div>
                <label class="text-xs font-black uppercase tracking-widest text-slate-700 block">Team / Collaborators</label>
                <p class="text-[11px] text-slate-400">Kosongkan jika project ini dikerjakan sendiri (Solo Project).</p>
            </div>
            <button type="button" @click="addMember()"
                class="px-3.5 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-lime-500 hover:text-slate-900 transition-colors shrink-0">
                + Add Member
            </button>
        </div>

        <template x-if="team.length === 0">
            <p class="text-xs text-slate-400 italic">Belum ada anggota tim (akan tampil sebagai Solo Project).</p>
        </template>

        <div class="space-y-3" x-show="team.length > 0">
            <template x-for="(member, index) in team" :key="index">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-2 items-center bg-white p-3 rounded-xl border border-slate-200">
                    <div class="md:col-span-4">
                        <input type="text" :name="`team_members[${index}][name]`" x-model="member.name"
                            placeholder="Nama Anggota"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-lime-500">
                    </div>
                    <div class="md:col-span-4">
                        <input type="text" :name="`team_members[${index}][role]`" x-model="member.role"
                            placeholder="Peran (e.g. UI/UX, Backend)"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-lime-500">
                    </div>
                    <div class="md:col-span-3">
                        <input type="url" :name="`team_members[${index}][link]`" x-model="member.link"
                            placeholder="Link profil (opsional)"
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-lime-500">
                    </div>
                    <div class="md:col-span-1 flex justify-end">
                        <button type="button" @click="removeMember(index)"
                            class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Remove">
                            ✕
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Section 4: Overview, Challenge, Solution, Impact --}}
    <div class="space-y-2">
        <label class="text-xs font-black uppercase tracking-widest text-slate-400">Project Overview / Description *</label>
        <textarea name="deskripsi" rows="3" required
            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">{{ old('deskripsi', $project?->deskripsi) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Challenges (Tantangan)</label>
            <textarea name="tantangan" rows="3"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">{{ old('tantangan', $project?->tantangan) }}</textarea>
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Solution (Solusi)</label>
            <textarea name="solusi" rows="3"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">{{ old('solusi', $project?->solusi) }}</textarea>
        </div>
    </div>

    {{-- Section 5: Key Features (Dynamic Repeater) --}}
    <div class="p-5 bg-slate-50/80 border border-slate-200/80 rounded-2xl space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div>
                <label class="text-xs font-black uppercase tracking-widest text-slate-700 block">Key Features</label>
                <p class="text-[11px] text-slate-400">Daftar fitur unggulan agar mudah dibaca dalam bentuk poin.</p>
            </div>
            <button type="button" @click="addFeature()"
                class="px-3.5 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-lime-500 hover:text-slate-900 transition-colors shrink-0">
                + Add Feature
            </button>
        </div>

        <template x-if="features.length === 0">
            <p class="text-xs text-slate-400 italic">Belum ada poin fitur utama.</p>
        </template>

        <div class="space-y-2" x-show="features.length > 0">
            <template x-for="(feature, index) in features" :key="index">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-mono text-slate-400 w-6 text-right" x-text="String(index + 1).padStart(2, '0')"></span>
                    <input type="text" :name="`key_features[${index}]`" x-model="features[index]"
                        placeholder="e.g. Role-based access control untuk Admin & Staff"
                        class="flex-1 px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs outline-none focus:border-lime-500">
                    <button type="button" @click="removeFeature(index)"
                        class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors" title="Remove">
                        ✕
                    </button>
                </div>
            </template>
        </div>
    </div>

    <div class="space-y-2">
        <label class="text-xs font-black uppercase tracking-widest text-slate-400">Impact / Result</label>
        <textarea name="impact" rows="2"
            placeholder="e.g. Memangkas waktu rekap laporan dari 2 hari menjadi 5 menit, digunakan oleh 40+ pengguna."
            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">{{ old('impact', $project?->impact) }}</textarea>
    </div>

    {{-- Section 6: Links & Media --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">GitHub Link</label>
            <input type="url" name="link_github" value="{{ old('link_github', $project?->link_github) }}"
                placeholder="https://github.com/..."
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Live Project Link</label>
            <input type="url" name="link_project" value="{{ old('link_project', $project?->link_project) }}"
                placeholder="https://yourproject.com"
                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-lime-400/20 outline-none transition-all text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Main Image</label>
            <input type="file" name="image"
                class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-lime-100 file:text-lime-700 hover:file:bg-lime-200">
        </div>
        <div class="space-y-2">
            <label class="text-xs font-black uppercase tracking-widest text-slate-400">Additional Screenshots (Multiple)</label>
            <input type="file" name="new_screenshots[]" multiple
                class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200">
        </div>
    </div>

    {{-- Section 7: Tech Stack --}}
    <div class="space-y-3">
        <label class="text-xs font-black uppercase tracking-widest text-slate-400 flex items-center gap-2">
            Tech Stack
            <span class="text-[10px] lowercase font-medium text-slate-400">(Pulled from your Skills table)</span>
        </label>

        <div class="flex flex-wrap gap-2 max-h-52 overflow-y-auto p-1 custom-scrollbar items-center">
            @forelse($skills as $skill)
            <label class="group relative cursor-pointer select-none">
                <input type="checkbox" name="tech_stack[]" value="{{ $skill->name }}"
                    @checked($project && in_array($skill->name, $project->tech_stack ?? []))
                    class="sr-only peer">

                <div class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-500
                    peer-checked:bg-lime-400 peer-checked:border-lime-400 peer-checked:text-slate-900
                    hover:bg-slate-100 transition-all duration-200 flex items-center gap-2">
                    @if($skill->icon_url)
                    <img src="{{ $skill->icon_url }}" class="w-3.5 h-3.5 object-contain grayscale group-hover:grayscale-0 peer-checked:grayscale-0">
                    @endif
                    <span>{{ $skill->name }}</span>
                </div>
            </label>
            @empty
            <p class="text-xs text-slate-400 italic">No skills found. Please add skills in the Skills menu first.</p>
            @endforelse
            <a href="{{ route('skill.edit') }}" class="text-[11px] text-lime-600 hover:text-lime-700 font-bold underline decoration-dotted ml-1">
                + Add New Skill
            </a>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-4 border-t border-slate-100">
        <label class="inline-flex items-center gap-3 cursor-pointer select-none">
            <input type="hidden" name="is_visible" value="0">
            <input type="checkbox" name="is_visible" value="1"
                @checked(old('is_visible', $project ? $project->is_visible : true))
                class="w-4 h-4 rounded accent-lime-500">
            <span class="text-xs font-bold text-slate-600">Tampilkan di Portofolio Publik</span>
        </label>

        <button type="submit" class="px-8 py-3.5 bg-slate-900 text-white rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-lime-400 hover:text-slate-900 transition-all duration-300 cursor-pointer">
            {{ $project ? 'Update Project' : 'Save Project' }} →
        </button>
    </div>
</form>
