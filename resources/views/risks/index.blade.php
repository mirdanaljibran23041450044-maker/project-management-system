@section('title', 'Risk Intelligence')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex items-center gap-6">
            <a href="{{ route('projects.show', $project->id) }}" class="w-10 h-10 bg-white/5 border border-white/5 rounded-lg flex items-center justify-center text-slate-500 hover:text-white transition group">
                <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-white tracking-tighter">
                    Risk <span class="text-gradient-tech">Intelligence</span>
                </h2>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">{{ $project->name }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Analysis Panel -->
            <div class="lg:col-span-1">
                <div class="bg-card-tech p-8 rounded-2xl sticky top-10 border-t-2 border-indigo-500">
                    <h3 class="text-xs font-bold text-white uppercase tracking-[0.3em] mb-8 italic">New Node Analysis //</h3>
                    
                    <form action="{{ route('risks.store', $project->id) }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Risk Description</label>
                            <input type="text" name="description" required placeholder="Aktivitas kritis..." class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs px-4 py-2.5">
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div>
                                <label class="text-[8px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Sev</label>
                                <input type="number" name="severity" min="1" max="10" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs text-center py-2">
                            </div>
                            <div>
                                <label class="text-[8px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Occ</label>
                                <input type="number" name="occurrence" min="1" max="10" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs text-center py-2">
                            </div>
                            <div>
                                <label class="text-[8px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Det</label>
                                <input type="number" name="detection" min="1" max="10" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs text-center py-2">
                            </div>
                        </div>

                        <div>
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Mitigation Pipeline</label>
                            <textarea name="mitigation_plan" rows="3" placeholder="Strategy..." class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs p-4"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white text-[10px] font-bold py-3 rounded-lg transition-all uppercase tracking-widest shadow-neon">
                            Inject Analysis
                        </button>
                    </form>

                    <div class="mt-10 p-6 rounded-xl bg-white/5 border border-white/5 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-bold text-slate-600 uppercase tracking-widest">> 100 RPN</span>
                            <span class="text-[8px] font-black text-red-500 uppercase tracking-widest">Critical</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-bold text-slate-600 uppercase tracking-widest">50-100 RPN</span>
                            <span class="text-[8px] font-black text-amber-500 uppercase tracking-widest">Warning</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Risk Stream -->
            <div class="lg:col-span-2 space-y-6">
                <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] px-2">Risk Stream //</h3>

                @forelse($risks as $risk)
                    <div class="bg-card-tech p-8 rounded-2xl group relative overflow-hidden">
                        @php
                            $accentColor = 'bg-slate-700';
                            $scoreText = 'text-slate-400';
                            if($risk->rpn_score >= 100) {
                                $accentColor = 'bg-red-500 shadow-neon';
                                $scoreText = 'text-red-500';
                            } elseif($risk->rpn_score >= 50) {
                                $accentColor = 'bg-amber-500';
                                $scoreText = 'text-amber-500';
                            }
                        @endphp
                        
                        <div class="absolute left-0 top-0 bottom-0 w-1 {{ $accentColor }}"></div>
                        
                        <div class="relative z-10">
                            <div class="flex flex-col md:flex-row justify-between items-start gap-6 mb-8">
                                <div class="space-y-4">
                                    <h4 class="text-xl font-bold text-white tracking-tight leading-tight">{{ $risk->description }}</h4>
                                    <div class="flex gap-2">
                                        <span class="px-2 py-1 bg-white/5 rounded text-[8px] font-bold text-slate-500 uppercase tracking-widest border border-white/5">S: {{ $risk->severity }}</span>
                                        <span class="px-2 py-1 bg-white/5 rounded text-[8px] font-bold text-slate-500 uppercase tracking-widest border border-white/5">O: {{ $risk->occurrence }}</span>
                                        <span class="px-2 py-1 bg-white/5 rounded text-[8px] font-bold text-slate-500 uppercase tracking-widest border border-white/5">D: {{ $risk->detection }}</span>
                                    </div>
                                </div>
                                <div class="bg-white/5 border border-white/5 p-4 rounded-xl text-center min-w-[100px]">
                                    <span class="text-[8px] font-bold uppercase tracking-widest text-slate-600 block mb-1">RPN INDEX</span>
                                    <span class="text-3xl font-black {{ $scoreText }} tracking-tighter">{{ $risk->rpn_score }}</span>
                                </div>
                            </div>

                            @if($risk->mitigation_plan)
                                <div class="bg-white/5 border-l-2 border-indigo-500/20 p-4 rounded mb-8">
                                    <p class="text-[8px] font-bold text-indigo-400 uppercase tracking-widest mb-1">Mitigation Pipeline:</p>
                                    <p class="text-xs text-slate-400 leading-relaxed">{{ $risk->mitigation_plan }}</p>
                                </div>
                            @endif

                            <div class="flex items-center justify-between border-t border-white/5 pt-6">
                                <form action="{{ route('risks.updateStatus', $risk->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="text-[9px] font-bold uppercase tracking-widest rounded-lg border-white/5 bg-white/5 text-slate-400 py-1.5 px-4 focus:ring-indigo-500">
                                        <option value="open" {{ $risk->status == 'open' ? 'selected' : '' }}>Stream Open</option>
                                        <option value="mitigated" {{ $risk->status == 'mitigated' ? 'selected' : '' }}>Mitigated</option>
                                        <option value="closed" {{ $risk->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </form>
                                
                                <form action="{{ route('risks.destroy', $risk->id) }}" method="POST" onsubmit="return confirm('Purge analysis?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-700 hover:text-red-500 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-24 text-center bg-white/5 rounded-2xl border border-dashed border-white/10">
                        <p class="text-slate-600 font-bold uppercase tracking-widest text-[10px]">Zero critical nodes identified</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
