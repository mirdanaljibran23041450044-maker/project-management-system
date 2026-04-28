@section('title', 'Workload Analysis')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h2 class="text-3xl font-black text-white tracking-tighter">
                    Workload <span class="text-gradient-tech">Analysis</span>
                </h2>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Resource utilization stream</p>
            </div>
            <div class="bg-card-tech px-4 py-2 rounded-lg border border-white/5">
                <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Active Week: </span>
                <span class="text-[9px] font-bold text-white uppercase tracking-widest ml-2">{{ now()->startOfWeek()->format('d M') }} - {{ now()->endOfWeek()->format('d M') }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($employees as $employee)
                <div class="bg-card-tech p-6 rounded-2xl group transition-all relative overflow-hidden">
                    <div class="flex items-start justify-between mb-8">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold text-lg group-hover:scale-110 transition-transform">
                                {{ substr($employee->name, 0, 1) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-sm tracking-tight">{{ $employee->name }}</h3>
                                <p class="text-[9px] text-slate-600 font-bold uppercase tracking-widest">{{ $employee->department->name ?? 'Unsectorized' }}</p>
                            </div>
                        </div>
                        
                        @php
                            $accent = 'bg-emerald-500 shadow-neon';
                            $statusLabel = 'Operational';
                            $statusColor = 'text-emerald-500';

                            if($employee->active_tasks_count >= 5) {
                                $accent = 'bg-red-500 shadow-red-500/40';
                                $statusLabel = 'Overload';
                                $statusColor = 'text-red-500';
                            } elseif($employee->active_tasks_count >= 3) {
                                $accent = 'bg-amber-500';
                                $statusLabel = 'High Load';
                                $statusColor = 'text-amber-500';
                            }
                        @endphp
                        
                        <span class="text-[8px] font-black uppercase tracking-widest {{ $statusColor }} px-2 py-0.5 rounded border border-white/5">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between text-[9px] font-bold uppercase tracking-widest mb-2">
                                <span class="text-slate-600">Active Tasks</span>
                                <span class="text-white">{{ $employee->active_tasks_count }} / 5</span>
                            </div>
                            <div class="w-full h-1 bg-white/5 rounded-full overflow-hidden">
                                <div class="h-full {{ $accent }} transition-all duration-1000" style="width: {{ min(($employee->active_tasks_count / 5) * 100, 100) }}%"></div>
                            </div>
                        </div>

                        <div class="bg-white/5 p-4 rounded-xl border border-white/5 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Time Logs</span>
                            </div>
                            <span class="text-lg font-black text-white tracking-tighter">{{ $employee->total_hours }}h</span>
                        </div>
                    </div>

                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-white/5">
                        <div class="h-full {{ $accent }} opacity-20" style="width: {{ min(($employee->active_tasks_count / 5) * 100, 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($employees->isEmpty())
            <div class="py-24 text-center bg-white/5 rounded-2xl border border-dashed border-white/10">
                <p class="text-slate-600 font-bold uppercase tracking-widest text-[10px]">No personnel nodes mapped</p>
            </div>
        @endif

    </div>
</x-app-layout>
