@section('title', 'New Initiative')

<x-app-layout>
    <div class="max-w-3xl mx-auto space-y-10">
        
        <!-- Header -->
        <div class="flex items-center gap-6">
            <a href="{{ route('projects.index') }}" class="w-10 h-10 bg-white/5 border border-white/5 rounded-lg flex items-center justify-center text-slate-500 hover:text-white transition group">
                <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-3xl font-black text-white tracking-tighter">
                    Initialize <span class="text-gradient-tech">Project</span>
                </h2>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Operational resource allocation</p>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-card-tech p-10 rounded-2xl border-t-2 border-indigo-500">
            <form action="{{ route('projects.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <div class="space-y-6">
                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3 block">Project Identifier</label>
                        <input type="text" name="name" id="name" required placeholder="Nama Inisiatif..." class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-sm px-4 py-3 placeholder-slate-800 transition-all">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3 block">Strategic Brief</label>
                        <textarea name="description" id="description" rows="4" placeholder="Deskripsi operasional..." class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-sm p-4 placeholder-slate-800 transition-all"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-3 block">Initial Status</label>
                            <select name="status" id="status" class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-sm px-4 py-3 transition-all">
                                <option value="pending" class="bg-slate-900">Pending Pipeline</option>
                                <option value="active" class="bg-slate-900">Active Node</option>
                                <option value="completed" class="bg-slate-900">Archived/Complete</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-8 border-t border-white/5">
                    <a href="{{ route('projects.index') }}" class="text-[10px] font-bold text-slate-600 hover:text-white uppercase tracking-widest transition-colors">Discard Analysis</a>
                    <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white text-xs font-bold px-8 py-3 rounded-lg transition-all shadow-neon uppercase tracking-widest">
                        Inject To Stream
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>