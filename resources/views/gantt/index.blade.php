@section('title', 'Timeline')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="flex items-center gap-6">
                <a href="{{ route('projects.show', $project->id) }}" class="w-10 h-10 bg-white/5 border border-white/5 rounded-lg flex items-center justify-center text-slate-500 hover:text-white transition group">
                    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h2 class="text-3xl font-black text-white tracking-tighter">
                        Strategic <span class="text-gradient-tech">Timeline</span>
                    </h2>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">{{ $project->name }}</p>
                </div>
            </div>
            
            <div class="hidden lg:flex items-center gap-6 bg-white/5 border border-white/5 px-6 py-2 rounded-full">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-neon"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Done</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Review</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                    <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Processing</span>
                </div>
            </div>
        </div>

        @if($tasks->isEmpty())
            <div class="py-24 text-center bg-white/5 rounded-2xl border border-dashed border-white/10">
                <p class="text-slate-600 font-bold uppercase tracking-widest text-[10px]">No active timeline data mapped</p>
            </div>
        @else
            <div class="bg-card-tech rounded-2xl overflow-hidden border border-white/5 shadow-2xl">
                <div class="overflow-x-auto custom-scrollbar">
                    <div class="min-w-max" style="width: {{ count($days) * 44 + 300 }}px">
                        
                        <!-- Timeline Header -->
                        <div class="flex border-b border-white/5 bg-[#020617]/80 backdrop-blur-xl sticky top-0 z-20">
                            <div class="w-[300px] flex-shrink-0 border-r border-white/5 p-6 font-bold text-slate-500 text-[10px] uppercase tracking-widest">
                                Resource Pipeline
                            </div>
                            <div class="flex flex-1">
                                @foreach($days as $day)
                                    <div class="w-[44px] flex-shrink-0 text-center py-4 border-r border-white/5 {{ $day['is_weekend'] ? 'bg-white/[0.02]' : '' }}">
                                        <p class="text-[8px] font-bold text-slate-700 uppercase tracking-tighter mb-1">{{ substr($day['day_name'], 0, 1) }}</p>
                                        <p class="text-xs font-bold text-white">{{ $day['day_number'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Timeline Stream -->
                        <div class="divide-y divide-white/5">
                            @foreach($tasks as $task)
                                <div class="flex group hover:bg-white/[0.02] transition-colors">
                                    <div class="w-[300px] flex-shrink-0 border-r border-white/5 p-6 flex flex-col justify-center">
                                        <span class="font-bold text-white text-xs truncate group-hover:text-indigo-400 transition-all">{{ $task->title }}</span>
                                        <div class="flex items-center gap-2 mt-2">
                                            <span class="text-[8px] text-slate-600 font-bold uppercase tracking-widest">{{ $task->assignedUser->name ?? '?' }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex flex-1 relative h-20 items-center">
                                        @foreach($days as $day)
                                            <div class="w-[44px] h-full flex-shrink-0 border-r border-white/5 {{ $day['is_weekend'] ? 'bg-white/[0.01]' : '' }}"></div>
                                        @endforeach

                                        @php
                                            $startOffset = $minDate->diffInDays($task->start_date);
                                            $duration = Carbon::parse($task->start_date)->diffInDays($task->due_date) + 1;
                                            $accent = 'bg-indigo-500 shadow-neon';
                                            if($task->status == 'in_review') $accent = 'bg-amber-500';
                                            if($task->status == 'done') $accent = 'bg-emerald-500';
                                            if($task->due_date->isPast() && $task->status != 'done' && $task->status != 'in_review') $accent = 'bg-red-500 shadow-red-500/20';
                                        @endphp
                                        
                                        <div class="absolute h-6 rounded-full {{ $accent }} group/bar transition-all duration-500 hover:scale-[1.02] hover:brightness-110 cursor-pointer z-10"
                                             style="left: {{ $startOffset * 44 + 4 }}px; width: {{ $duration * 44 - 8 }}px;">
                                            <div class="absolute inset-0 bg-white/20 opacity-0 group-hover/bar:opacity-100 transition-opacity rounded-full"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
