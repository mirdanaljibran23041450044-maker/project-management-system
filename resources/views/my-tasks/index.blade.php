@section('title', 'Workspace')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-white tracking-tighter mb-2">
                    My <span class="text-gradient-tech">Workspace</span>
                </h2>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Operational node for {{ Auth::user()->name }}</p>
            </div>
            <div class="bg-card-tech px-6 py-4 rounded-xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest leading-none mb-1">Weekly Focus</p>
                    <p class="text-xl font-black text-white leading-none">{{ $weeklyHours }} <span class="text-[10px] text-slate-500">HRS</span></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- Left: Task Pipeline -->
            <div class="lg:col-span-2 space-y-12">
                
                @if($upcomingDeadlines->count() > 0)
                    <div class="bg-red-500/10 border border-red-500/20 rounded-2xl p-6 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center text-white shadow-neon animate-pulse">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-white tracking-tight">Critical Deadlines</h4>
                                <p class="text-[10px] font-bold text-red-400 uppercase tracking-widest">{{ $upcomingDeadlines->count() }} Tasks require immediate attention</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Pipeline Sections -->
                <div class="space-y-10">
                    
                    <!-- ACTIVE PIPELINE -->
                    <div class="space-y-6">
                        <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shadow-neon"></span>
                            Active Pipeline ({{ $inProgressTasks->count() }})
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($inProgressTasks as $task)
                                <div class="bg-card-tech p-6 rounded-2xl group transition-all">
                                    <p class="text-[9px] font-bold text-indigo-400 uppercase tracking-widest mb-2">{{ $task->project->name }}</p>
                                    <h4 class="text-sm font-bold text-white mb-6 leading-relaxed group-hover:text-indigo-400 transition-colors">{{ $task->title }}</h4>
                                    
                                    <div class="flex justify-between items-center pt-4 border-t border-white/5">
                                        @if($task->activeTimeLog)
                                            <div class="flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                <span class="text-[9px] font-bold text-emerald-500 uppercase tracking-widest">Tracking...</span>
                                            </div>
                                        @else
                                            <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="in_review">
                                                <button type="submit" class="text-[9px] font-bold bg-white text-black px-4 py-2 rounded border border-white hover:bg-black hover:text-white transition-all uppercase tracking-widest">
                                                    Finalize
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('tasks.show', $task->id) }}" class="text-slate-600 hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- REVIEW QUEUE -->
                    @if($inReviewTasks->count() > 0)
                    <div class="space-y-6">
                        <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Review Queue ({{ $inReviewTasks->count() }})
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($inReviewTasks as $task)
                                <div class="bg-card-tech p-6 rounded-2xl opacity-60 hover:opacity-100 transition-all">
                                    <p class="text-[9px] font-bold text-amber-500 uppercase tracking-widest mb-2">{{ $task->project->name }}</p>
                                    <h4 class="text-sm font-bold text-white mb-6 leading-relaxed">{{ $task->title }}</h4>
                                    <div class="flex justify-between items-center pt-4 border-t border-white/5">
                                        <span class="text-[9px] font-bold text-slate-600 uppercase tracking-widest italic">Awaiting Approval</span>
                                        <a href="{{ route('tasks.show', $task->id) }}" class="text-[9px] font-bold text-indigo-400 uppercase tracking-widest">Details</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- BACKLOG -->
                    <div class="space-y-6">
                        <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-700"></span>
                            Task Backlog ({{ $todoTasks->count() }})
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($todoTasks as $task)
                                <div class="bg-card-tech p-6 rounded-2xl group transition-all">
                                    <p class="text-[9px] font-bold text-slate-600 uppercase tracking-widest mb-2">{{ $task->project->name }}</p>
                                    <h4 class="text-sm font-bold text-white mb-6 leading-relaxed group-hover:text-indigo-400 transition-colors">{{ $task->title }}</h4>
                                    <div class="flex justify-between items-center pt-4 border-t border-white/5">
                                        <span class="text-[9px] font-bold text-slate-600 uppercase tracking-widest">ETA: {{ $task->due_date ? $task->due_date->format('d M') : 'N/A' }}</span>
                                        <a href="{{ route('tasks.show', $task->id) }}" class="text-[9px] font-bold text-slate-700 group-hover:text-white transition-colors">Details</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right: Performance Intelligence -->
            <div class="space-y-10">
                <div class="bg-card-tech p-8 rounded-2xl border-t-2 border-indigo-500">
                    <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em] mb-10 italic">Intelligence //</h3>
                    
                    @php
                        $total = $tasks->count();
                        $done = $completedTasks->count();
                        $prog = $total > 0 ? round(($done / $total) * 100) : 0;
                    @endphp
                    
                    <div class="space-y-10">
                        <div>
                            <div class="flex justify-between text-[9px] font-bold uppercase tracking-widest mb-3">
                                <span class="text-slate-600">Completion Index</span>
                                <span class="text-white">{{ $prog }}%</span>
                            </div>
                            <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                <div class="bg-indigo-500 h-full rounded-full transition-all duration-[2000ms] shadow-neon" style="width: {{ $prog }}%"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/5 p-4 rounded-xl border border-white/5">
                                <p class="text-[9px] font-bold text-slate-600 uppercase tracking-widest mb-1">Archived</p>
                                <p class="text-2xl font-black text-white tracking-tighter">{{ $done }}</p>
                            </div>
                            <div class="bg-white/5 p-4 rounded-xl border border-white/5">
                                <p class="text-[9px] font-bold text-slate-600 uppercase tracking-widest mb-1">Assigned</p>
                                <p class="text-2xl font-black text-white tracking-tighter">{{ $total }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HISTORY -->
                <div class="space-y-6">
                    <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-neon"></span>
                        Recent History
                    </h3>
                    <div class="space-y-2">
                        @foreach($completedTasks->take(4) as $task)
                            <div class="bg-white/5 border border-white/5 p-4 rounded-xl flex items-center gap-4 group hover:bg-white/10 transition-all">
                                <div class="w-8 h-8 rounded bg-emerald-500/10 text-emerald-500 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-white truncate">{{ $task->title }}</p>
                                    <p class="text-[8px] text-slate-600 font-bold uppercase tracking-widest">{{ $task->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
