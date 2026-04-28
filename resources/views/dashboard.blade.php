@section('title', 'Overview')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Tech Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-white tracking-tighter mb-2">
                    System <span class="text-gradient-tech">Overview</span>
                </h2>
                <p class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em]">Real-time organizational intelligence</p>
            </div>
            <div class="flex items-center gap-3 bg-white/5 border border-white/5 px-6 py-3 rounded-2xl">
                <div class="text-right">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-none mb-1">Today</p>
                    <p class="text-sm font-black text-white leading-none">{{ now()->translatedFormat('d M Y') }}</p>
                </div>
                <div class="w-px h-8 bg-white/10"></div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-neon"></span>
                    <span class="text-[10px] font-bold text-white uppercase tracking-widest">Active</span>
                </div>
            </div>
        </div>

        <!-- Metric Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $metrics = [
                    ['label' => 'Total Projects', 'value' => $totalProjects, 'trend' => '+2.4%', 'icon' => 'folder'],
                    ['label' => 'Active Now', 'value' => $activeProjects, 'trend' => 'Stable', 'icon' => 'zap'],
                    ['label' => 'Task Backlog', 'value' => $totalTasks, 'trend' => '-5%', 'icon' => 'grid'],
                    ['label' => 'Completed', 'value' => $completedTasks, 'trend' => '+12%', 'icon' => 'check'],
                ];
            @endphp

            @foreach($metrics as $m)
                <div class="bg-card-tech p-6 rounded-2xl flex flex-col justify-between h-40">
                    <div class="flex items-center justify-between">
                        <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/5 flex items-center justify-center text-slate-400">
                             @if($m['icon'] == 'folder') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                             @elseif($m['icon'] == 'zap') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                             @elseif($m['icon'] == 'grid') <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                             @else <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> @endif
                        </div>
                        <span class="text-[10px] font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded border border-emerald-500/20">{{ $m['trend'] }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">{{ $m['label'] }}</p>
                        <h4 class="text-3xl font-black text-white tracking-tighter">{{ $m['value'] }}</h4>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Performance Section -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-card-tech p-8 rounded-2xl">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-black text-white uppercase tracking-widest italic">Performance //</h3>
                        <a href="{{ route('admin.workload') }}" class="text-[10px] font-bold text-indigo-400 hover:text-white transition uppercase tracking-widest">Detail Analytics →</a>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-6 rounded-xl bg-white/5 border border-white/5 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Total Employees</p>
                                <p class="text-2xl font-black text-white tracking-tighter">{{ $totalEmployees }}</p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            </div>
                        </div>
                        <div class="p-6 rounded-xl bg-white/5 border border-white/5 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Active Departments</p>
                                <p class="text-2xl font-black text-white tracking-tighter">{{ $departmentCount }}</p>
                            </div>
                            <div class="w-10 h-10 rounded-full bg-cyan-500/10 flex items-center justify-center text-cyan-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 relative h-40 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 p-8 overflow-hidden group">
                        <div class="absolute inset-0 bg-black/20 backdrop-blur-[2px]"></div>
                        <div class="relative z-10 flex flex-col justify-between h-full">
                            <div>
                                <h4 class="text-2xl font-black text-white tracking-tighter leading-none mb-2">Project Portfolio</h4>
                                <p class="text-xs font-bold text-white/60 uppercase tracking-widest">Manage your organization's strategic initiatives</p>
                            </div>
                            <a href="{{ route('projects.index') }}" class="w-fit px-6 py-2 bg-white text-black font-bold text-xs rounded-lg hover:scale-105 transition shadow-xl uppercase tracking-widest">Explore Index</a>
                        </div>
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-125 transition-transform duration-700"></div>
                    </div>
                </div>
            </div>

            <!-- Risk Intelligence -->
            <div class="space-y-6">
                <div class="bg-card-tech p-8 rounded-2xl">
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-[0.3em] mb-8">Risk Intelligence</h3>
                    
                    <div class="flex items-end justify-between mb-4">
                        <h4 class="text-5xl font-black text-white tracking-tighter">{{ $criticalRisks }}</h4>
                        <span class="text-[10px] font-bold text-red-400 uppercase tracking-widest mb-2">Critical Risks</span>
                    </div>
                    
                    <div class="w-full bg-white/5 h-1 rounded-full mb-6">
                        <div class="h-full bg-red-500 shadow-neon rounded-full" style="width: {{ $criticalRisks > 0 ? '75%' : '5%' }}"></div>
                    </div>
                    
                    <p class="text-[10px] font-bold text-slate-500 leading-relaxed uppercase tracking-widest">
                        {{ $criticalRisks > 0 ? 'Immediate mitigation required for high-risk nodes.' : 'System stability within optimal parameters.' }}
                    </p>
                </div>

                <div class="bg-slate-900/40 border border-indigo-500/20 p-8 rounded-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest">Live Feed</h3>
                            <div class="w-2 h-2 rounded-full bg-indigo-500 shadow-neon animate-pulse"></div>
                        </div>
                        <h4 class="text-4xl font-black text-white tracking-tighter mb-1">{{ $activeTimers }}</h4>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Collaborators Active Now</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>