@section('title', $project->name)

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <nav class="flex text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500 mb-2">
                    <a href="{{ route('projects.index') }}" class="hover:text-indigo-400 transition-colors">Portfolio</a>
                    <span class="mx-2 text-slate-700">/</span>
                    <span class="text-white">Active Node</span>
                </nav>
                <h2 class="text-3xl font-black text-white tracking-tighter">
                    {{ $project->name }} // <span class="text-indigo-500">Board</span>
                </h2>
                <div class="flex gap-4 mt-4">
                    <a href="{{ route('risks.index', $project->id) }}" class="text-[10px] font-bold text-slate-400 bg-white/5 border border-white/5 px-4 py-1.5 rounded hover:bg-red-500/10 hover:text-red-400 transition-all uppercase tracking-widest flex items-center gap-2">
                        Risk Intelligence
                    </a>
                    <a href="{{ route('gantt.index', $project->id) }}" class="text-[10px] font-bold text-slate-400 bg-white/5 border border-white/5 px-4 py-1.5 rounded hover:bg-indigo-500/10 hover:text-indigo-400 transition-all uppercase tracking-widest flex items-center gap-2">
                        Timeline
                    </a>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 px-4 py-2 rounded-lg bg-white/5 border border-white/5">
                    <span class="w-2 h-2 rounded-full {{ $project->status === 'active' ? 'bg-emerald-500 shadow-neon' : 'bg-slate-700' }}"></span>
                    <span class="text-[10px] font-bold text-white uppercase tracking-widest">{{ $project->status }}</span>
                </div>
            </div>
        </div>

        @can('manage-projects')
        <!-- Quick Action Form -->
        <div class="bg-card-tech p-6 rounded-2xl border-l-4 border-indigo-500">
            <h3 class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em] mb-6">Quick Task Initialization //</h3>
            <form action="{{ route('tasks.store', $project->id) }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                @csrf
                <div class="md:col-span-5">
                    <input type="text" name="title" placeholder="Aktivitas baru..." required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs px-4 py-2.5 placeholder-slate-700">
                </div>
                <div class="md:col-span-2">
                    <input type="date" name="due_date" class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-[10px] px-3 py-2 uppercase">
                </div>
                <div class="md:col-span-3">
                    <select name="assigned_to" class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs px-3 py-2.5">
                        <option value="" class="bg-slate-900">Assign To</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" class="bg-slate-900">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white text-[10px] font-bold py-2.5 rounded-lg transition-all uppercase tracking-widest">
                        Initialize
                    </button>
                </div>
            </form>
        </div>
        @endcan

        <!-- Kanban Board -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-start">
            
            @php
                $columns = [
                    ['label' => 'Backlog', 'tasks' => $todo, 'color' => 'slate'],
                    ['label' => 'Progress', 'tasks' => $inProgress, 'color' => 'indigo'],
                    ['label' => 'Review', 'tasks' => $inReview, 'color' => 'amber'],
                    ['label' => 'Deployed', 'tasks' => $done, 'color' => 'emerald'],
                ];
            @endphp

            @foreach($columns as $col)
                <div class="flex flex-col gap-4 min-h-[500px]">
                    <div class="flex items-center justify-between px-2 mb-2">
                        <h3 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-{{ $col['color'] }}-500 {{ $col['color'] == 'indigo' ? 'shadow-neon' : '' }}"></span>
                            {{ $col['label'] }}
                        </h3>
                        <span class="text-[9px] font-bold text-slate-600 bg-white/5 px-2 py-0.5 rounded border border-white/5">{{ $col['tasks']->count() }}</span>
                    </div>
                    
                    <div class="space-y-4">
                        @foreach($col['tasks'] as $task)
                            <div class="bg-card-tech p-5 rounded-xl group relative overflow-hidden border-l-2 border-transparent hover:border-{{ $col['color'] }}-500 transition-all duration-300">
                                <div class="flex flex-col gap-3">
                                    <h4 class="text-xs font-bold text-white tracking-tight leading-relaxed group-hover:text-indigo-400 transition-colors cursor-pointer" onclick="window.location='{{ route('tasks.show', $task->id) }}'">
                                        {{ $task->title }}
                                    </h4>
                                    
                                    <div class="flex items-center justify-between pt-4 border-t border-white/5">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded bg-indigo-500/10 text-indigo-400 flex items-center justify-center text-[8px] font-bold">
                                                {{ $task->assignedUser ? substr($task->assignedUser->name, 0, 1) : '?' }}
                                            </div>
                                            @if($task->due_date)
                                                <span class="text-[8px] font-bold text-slate-500 uppercase tracking-widest">
                                                    {{ $task->due_date->format('d M') }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="flex gap-2">
                                            @if($task->status == 'todo' && Auth::user()->can('manage-projects'))
                                                <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="in_progress">
                                                    <button type="submit" class="text-slate-600 hover:text-indigo-400 transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                                    </button>
                                                </form>
                                            @elseif($task->status == 'in_review' && Auth::user()->role == 'admin')
                                                <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="done">
                                                    <button type="submit" class="text-emerald-500/60 hover:text-emerald-400 transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($col['tasks']->isEmpty())
                        <div class="h-32 border border-dashed border-white/5 rounded-xl flex items-center justify-center">
                            <span class="text-[8px] font-bold text-slate-700 uppercase tracking-widest">Idle Column</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>