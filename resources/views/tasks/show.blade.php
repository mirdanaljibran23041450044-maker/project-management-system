@section('title', 'Task Details')

<x-app-layout>
    <div class="max-w-5xl mx-auto space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
            <div class="flex items-center gap-6">
                <a href="{{ route('projects.show', $task->project_id) }}" class="w-10 h-10 bg-white/5 border border-white/5 rounded-lg flex items-center justify-center text-slate-500 hover:text-white transition group">
                    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                </a>
                <div>
                    <h2 class="text-3xl font-black text-white tracking-tighter">
                        Task <span class="text-gradient-tech">Analysis</span>
                    </h2>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">{{ $task->project->name }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-md text-[9px] font-bold uppercase tracking-widest bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">
                    {{ str_replace('_', ' ', $task->status) }}
                </span>
            </div>
        </div>

        <!-- Main Task Info -->
        <div class="bg-card-tech p-10 rounded-2xl border-t-2 border-indigo-500">
            <div class="space-y-8">
                <div>
                    <h1 class="text-3xl font-black text-white tracking-tight mb-4 leading-tight">{{ $task->title }}</h1>
                    <div class="flex flex-wrap gap-8 text-xs font-bold uppercase tracking-widest text-slate-500">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-700 italic">PIC //</span>
                            <span class="text-white">{{ $task->assignedUser->name ?? 'None' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-700 italic">ETA //</span>
                            <span class="text-white">{{ $task->due_date ? $task->due_date->format('d M Y') : '?' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <!-- Checklist & Content -->
            <div class="lg:col-span-2 space-y-10">
                
                <!-- Checklist -->
                <div class="bg-card-tech p-8 rounded-2xl">
                    @php
                        $totalSubtasks = $task->subtasks->count();
                        $completedSubtasks = $task->subtasks->where('is_completed', true)->count();
                        $percentage = $totalSubtasks > 0 ? round(($completedSubtasks / $totalSubtasks) * 100) : 0;
                    @endphp
                    
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-xs font-black text-white uppercase tracking-[0.3em] italic">Sub-Task Pipeline //</h3>
                        <span class="text-[9px] font-bold text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded border border-indigo-500/20">{{ $percentage }}% Complete</span>
                    </div>

                    <div class="w-full bg-white/5 h-1 rounded-full mb-8">
                        <div class="bg-indigo-500 h-full rounded-full transition-all duration-1000 shadow-neon" style="width: {{ $percentage }}%"></div>
                    </div>

                    <div class="space-y-3 mb-8">
                        @foreach($task->subtasks as $subtask)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-white/[0.02] border border-white/5 group transition-all hover:bg-white/[0.05]">
                                <div class="flex items-center gap-4 flex-1">
                                    <form action="{{ route('subtasks.updateStatus', $subtask->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="checkbox" onchange="this.form.submit()" {{ $subtask->is_completed ? 'checked' : '' }} 
                                            class="w-4 h-4 bg-transparent border-white/10 rounded focus:ring-indigo-500 text-indigo-500 cursor-pointer">
                                    </form>
                                    <span class="text-xs font-bold {{ $subtask->is_completed ? 'text-slate-700 line-through' : 'text-slate-300' }}">
                                        {{ $subtask->title }}
                                    </span>
                                </div>
                                <form action="{{ route('subtasks.destroy', $subtask->id) }}" method="POST" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-600 hover:text-red-500 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('subtasks.store', $task->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="title" placeholder="Inject new sub-task..." required 
                            class="flex-1 bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-xs px-4 py-2 placeholder-slate-800">
                        <button type="submit" class="bg-white text-black font-bold text-[10px] px-4 py-2 rounded-lg hover:bg-indigo-500 hover:text-white transition-all uppercase tracking-widest">
                            Add
                        </button>
                    </form>
                </div>

                <!-- Discussion -->
                <div class="bg-card-tech p-8 rounded-2xl">
                    <h3 class="text-xs font-black text-white uppercase tracking-[0.3em] mb-8 italic">Discussion Stream //</h3>

                    <div class="space-y-6 mb-10">
                        @foreach($task->comments as $comment)
                            <div class="flex gap-4">
                                <div class="w-8 h-8 rounded bg-white/5 border border-white/5 flex items-center justify-center font-bold text-slate-500 text-[10px] flex-shrink-0">
                                    {{ substr($comment->user->name ?? '?', 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="font-bold text-slate-300 text-[10px] uppercase tracking-widest">{{ $comment->user->name ?? 'User' }}</span>
                                        <span class="text-[8px] text-slate-600 font-bold uppercase tracking-widest">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-slate-400 text-xs leading-relaxed">{{ $comment->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('comments.store', $task->id) }}" method="POST" class="space-y-4 pt-8 border-t border-white/5">
                        @csrf
                        <textarea name="content" rows="3" class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-xs p-4 placeholder-slate-800" placeholder="Broadcast observation..." required></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white text-[10px] font-bold px-6 py-2 rounded-lg transition-all shadow-neon uppercase tracking-widest">
                                Publish
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            <!-- Attachments Side -->
            <div class="space-y-10">
                <div class="bg-card-tech p-8 rounded-2xl">
                    <h3 class="text-xs font-black text-white uppercase tracking-[0.3em] mb-8 italic">Data Assets //</h3>

                    <div class="space-y-4 mb-10">
                        @foreach($task->attachments as $attachment)
                            <div class="p-4 rounded-xl bg-white/[0.02] border border-white/5 flex items-center justify-between group transition-all">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <div class="w-8 h-8 rounded bg-white/5 flex items-center justify-center text-slate-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold text-slate-300 truncate tracking-tight">{{ $attachment->file_name }}</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-2">
                                    <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="text-indigo-400 hover:text-white transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <form action="{{ route('attachments.store', $task->id) }}" method="POST" enctype="multipart/form-data" class="pt-8 border-t border-white/5">
                        @csrf
                        <div class="space-y-4">
                            <input type="file" name="attachment" required class="block w-full text-[10px] text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-[9px] file:font-black file:bg-white/5 file:text-slate-300 hover:file:bg-white/10 cursor-pointer">
                            <button type="submit" class="w-full bg-white/5 border border-white/5 hover:bg-white/10 text-white font-bold text-[9px] py-2 rounded-lg transition-all uppercase tracking-widest">
                                Upload Asset
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
