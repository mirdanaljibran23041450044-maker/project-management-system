@section('title', 'Stand-ups')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-white tracking-tighter mb-2">
                    Daily <span class="text-gradient-tech">Sync</span>
                </h2>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Operational transparency feed</p>
            </div>
            <div class="bg-card-tech px-4 py-2 rounded-lg">
                <p class="text-[10px] font-bold text-white uppercase tracking-widest">{{ now()->translatedFormat('d M Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Input Column -->
            <div class="lg:col-span-1">
                <div class="bg-card-tech p-8 rounded-2xl sticky top-10 border-t-2 border-indigo-500">
                    <h3 class="text-xs font-bold text-white uppercase tracking-[0.3em] mb-8 italic">Broadcast Status //</h3>

                    <form action="{{ route('standups.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Completed Work</label>
                                <textarea name="completed" rows="3" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs p-4 placeholder-slate-800" placeholder="Aktivitas hari ini..."></textarea>
                            </div>
                            <div>
                                <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Next Plans</label>
                                <textarea name="plans" rows="3" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs p-4 placeholder-slate-800" placeholder="Rencana besok..."></textarea>
                            </div>
                            <div>
                                <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Blockers (Optional)</label>
                                <textarea name="blockers" rows="2" class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs p-4 placeholder-slate-800" placeholder="Hambatan teknis..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white text-[10px] font-bold py-3 rounded-lg transition-all uppercase tracking-widest shadow-neon">
                            Publish Log
                        </button>
                    </form>
                </div>
            </div>

            <!-- Feed Column -->
            <div class="lg:col-span-2 space-y-8">
                <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] px-2">Operational Stream //</h3>

                @forelse($standups as $log)
                    <div class="bg-card-tech p-8 rounded-2xl group transition-all relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-br from-white/[0.02] to-transparent pointer-events-none"></div>
                        
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-8">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold text-xs">
                                        {{ substr($log->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-white tracking-tight leading-none mb-1">{{ $log->user->name }}</p>
                                        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">{{ $log->date->translatedFormat('d M Y') }}</p>
                                    </div>
                                </div>
                                @if($log->blockers)
                                    <span class="px-3 py-1 bg-red-500/10 text-red-400 text-[8px] font-bold rounded border border-red-500/20 uppercase tracking-widest">Incident</span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-white/5 p-5 rounded-xl border border-white/5">
                                    <h4 class="text-[8px] font-bold text-emerald-500 uppercase tracking-widest mb-3 flex items-center gap-2">
                                        Completed
                                    </h4>
                                    <p class="text-xs text-slate-400 leading-relaxed">{{ $log->completed }}</p>
                                </div>
                                <div class="bg-white/5 p-5 rounded-xl border border-white/5">
                                    <h4 class="text-[8px] font-bold text-indigo-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                                        Pipeline
                                    </h4>
                                    <p class="text-xs text-slate-400 leading-relaxed">{{ $log->plans }}</p>
                                </div>
                            </div>

                            @if($log->blockers)
                                <div class="mt-4 p-4 bg-red-500/5 border border-red-500/10 rounded-xl">
                                    <h4 class="text-[8px] font-bold text-red-500 uppercase tracking-widest mb-1">Blocker Detected:</h4>
                                    <p class="text-xs text-slate-300">{{ $log->blockers }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-24 bg-white/5 rounded-2xl border border-dashed border-white/10">
                        <p class="text-slate-600 font-bold uppercase tracking-widest text-[10px]">No operational logs broadcasted yet</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
