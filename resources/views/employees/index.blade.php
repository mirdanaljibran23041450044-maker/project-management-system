@section('title', 'Team Management')

<x-app-layout>
    <div class="space-y-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <h2 class="text-3xl font-black text-white tracking-tighter">
                    Team <span class="text-gradient-tech">Management</span>
                </h2>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.3em]">Resource access control node</p>
            </div>
            <div class="bg-card-tech px-4 py-2 rounded-lg">
                <span class="text-[10px] font-bold text-white uppercase tracking-widest">{{ $employees->count() }} Active Personnel</span>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-10">
            
            <!-- Registration Node -->
            <div class="xl:col-span-1">
                <div class="bg-card-tech p-8 rounded-2xl sticky top-10 border-t-2 border-indigo-500">
                    <h3 class="text-xs font-bold text-white uppercase tracking-[0.3em] mb-8 italic">Personnel Intake //</h3>
                    
                    @if (session('success'))
                        <div class="mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 px-4 py-3 rounded-lg text-[10px] font-bold uppercase tracking-widest">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('employees.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Full Name</label>
                            <input type="text" name="name" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs px-4 py-2.5 transition-all">
                        </div>
                        
                        <div>
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Identity (Email)</label>
                            <input type="email" name="email" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs px-4 py-2.5 transition-all">
                        </div>
                        
                        <div>
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Access Key</label>
                            <input type="password" name="password" required class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs px-4 py-2.5 transition-all">
                        </div>

                        <div>
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Node Sector (Department)</label>
                            <select name="department_id" class="w-full bg-white/5 border-white/5 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 text-white text-xs px-4 py-2.5 transition-all">
                                <option value="" class="bg-slate-900">Select Sector</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" class="bg-slate-900">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="text-[9px] font-bold text-slate-500 uppercase tracking-widest mb-2 block">Access Privilege</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="staff" class="peer sr-only" checked>
                                    <div class="bg-white/5 border border-white/5 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 text-center peer-checked:bg-indigo-500/20 peer-checked:border-indigo-500/40 peer-checked:text-indigo-400 transition-all">Staff</div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="role" value="admin" class="peer sr-only">
                                    <div class="bg-white/5 border border-white/5 rounded-lg px-4 py-2 text-[10px] font-bold text-slate-500 text-center peer-checked:bg-indigo-500/20 peer-checked:border-indigo-500/40 peer-checked:text-indigo-400 transition-all">Admin</div>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white text-[10px] font-bold py-3 rounded-lg transition-all shadow-neon uppercase tracking-widest">
                            Authorize Access
                        </button>
                    </form>
                </div>
            </div>

            <!-- Personnel Stream -->
            <div class="xl:col-span-2">
                <div class="bg-card-tech rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-white/[0.02] border-b border-white/5">
                                    <th class="py-4 px-6 text-[9px] font-black text-slate-500 uppercase tracking-[0.3em]">Personnel Identity</th>
                                    <th class="py-4 px-6 text-[9px] font-black text-slate-500 uppercase tracking-[0.3em]">Sector</th>
                                    <th class="py-4 px-6 text-[9px] font-black text-slate-500 uppercase tracking-[0.3em] text-right">Privilege</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach($employees as $employee)
                                    <tr class="hover:bg-white/[0.02] transition-colors group">
                                        <td class="py-5 px-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-8 h-8 rounded bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold text-xs">
                                                    {{ substr($employee->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <p class="font-bold text-white text-xs">{{ $employee->name }}</p>
                                                    <p class="text-[9px] text-slate-600 font-bold uppercase tracking-widest">{{ $employee->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-5 px-6">
                                            @if($employee->department)
                                                <span class="text-[9px] font-bold text-indigo-400 uppercase tracking-widest">{{ $employee->department->name }}</span>
                                            @else
                                                <span class="text-[9px] font-bold text-slate-700 uppercase tracking-widest italic">Unassigned</span>
                                            @endif
                                        </td>
                                        <td class="py-5 px-6 text-right">
                                            <span class="inline-flex px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest border {{ $employee->role == 'admin' ? 'border-indigo-500/20 text-indigo-400' : 'border-slate-800 text-slate-600' }}">
                                                {{ $employee->role }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
