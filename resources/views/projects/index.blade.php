@section('title', 'Projects')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-white tracking-tighter mb-2">
                    Project <span class="text-gradient-tech">Portfolio</span>
                </h2>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em]">Manage strategic initiatives</p>
            </div>
            @can('manage-projects')
                <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest shadow-neon transition-all hover:scale-105">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Create New
                </a>
            @endcan
        </div>

        <!-- Metric Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-card-tech p-6 rounded-2xl">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Total Initiatives</p>
                <h4 class="text-3xl font-black text-white tracking-tighter">{{ $projects->count() }}</h4>
            </div>
            <div class="bg-card-tech p-6 rounded-2xl border-l-4 border-indigo-500">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Active Projects</p>
                <h4 class="text-3xl font-black text-white tracking-tighter">{{ $projects->where('status', 'active')->count() }}</h4>
            </div>
            <div class="bg-card-tech p-6 rounded-2xl">
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Completed</p>
                <h4 class="text-3xl font-black text-white tracking-tighter">{{ $projects->where('status', 'completed')->count() }}</h4>
            </div>
        </div>

        <!-- Project Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($projects as $project)
                @php
                    $totalTasks = $project->tasks->count();
                    $doneTasks = $project->tasks->where('status', 'done')->count();
                    $progress = $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0;
                    $statusColor = $project->status === 'active' ? 'indigo' : ($project->status === 'completed' ? 'emerald' : 'amber');
                @endphp
                
                <div class="bg-card-tech group p-8 rounded-2xl relative overflow-hidden flex flex-col justify-between h-[340px]">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/[0.02] to-transparent pointer-events-none"></div>
                    
                    <div>
                        <div class="flex items-start justify-between mb-6">
                            <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/5 flex items-center justify-center font-black text-white group-hover:bg-indigo-500 group-hover:text-white transition-all duration-300">
                                {{ substr($project->name, 0, 1) }}
                            </div>
                            <span class="px-3 py-1 rounded-md text-[9px] font-bold uppercase tracking-widest bg-{{ $statusColor }}-500/10 text-{{ $statusColor }}-400 border border-{{ $statusColor }}-500/20">
                                {{ $project->status }}
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-white tracking-tight mb-2 group-hover:text-indigo-400 transition-colors">{{ $project->name }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ $project->description ?? 'No project brief provided.' }}</p>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between items-center text-[10px] font-bold uppercase tracking-widest mb-2">
                                <span class="text-slate-500">Utilization</span>
                                <span class="text-white">{{ $progress }}%</span>
                            </div>
                            <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                <div class="bg-indigo-500 h-full rounded-full transition-all duration-1000 shadow-neon" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex -space-x-2">
                                <div class="w-6 h-6 rounded-full bg-slate-800 border border-white/10 flex items-center justify-center text-[8px] font-bold text-slate-500">1</div>
                                <div class="w-6 h-6 rounded-full bg-slate-800 border border-white/10 flex items-center justify-center text-[8px] font-bold text-slate-500">2</div>
                            </div>
                            <a href="{{ route('projects.show', $project->id) }}" class="w-10 h-10 bg-white/5 border border-white/10 text-white rounded-lg hover:bg-indigo-500 hover:shadow-neon flex items-center justify-center transition-all group/btn">
                                <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="lg:col-span-3 py-24 text-center bg-white/5 rounded-2xl border border-dashed border-white/10">
                     <p class="text-slate-500 font-bold uppercase tracking-[0.3em] text-xs">Project list empty</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>