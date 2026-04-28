<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PMS') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-400 bg-[#020617] selection:bg-indigo-500/30">
        
        <div x-data="{ sidebarOpen: false, profileOpen: false }" class="flex h-screen overflow-hidden">
            
            <!-- Mobile Sidebar Overlay -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="sidebarOpen = false"
                 class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm md:hidden" style="display: none;"></div>

            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
                   class="fixed inset-y-0 left-0 z-50 w-64 bg-[#020617] border-r border-white/5 transition-transform duration-300 ease-out md:relative md:translate-x-0 flex flex-col">
                
                <!-- Logo -->
                <div class="h-16 flex items-center px-6 border-b border-white/5">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded bg-indigo-500 shadow-neon"></div>
                        <span class="font-black text-lg tracking-tighter text-white uppercase italic">PMS //</span>
                    </div>
                </div>
                
                <!-- Nav -->
                <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto custom-scrollbar">
                    <p class="px-3 text-[10px] font-bold text-slate-600 uppercase tracking-[0.2em] mb-4">Platform</p>
                    
                    <x-nav-link-tech href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" icon="grid" label="Overview" />
                    <x-nav-link-tech href="{{ route('projects.index') }}" :active="request()->routeIs('projects.*')" icon="folder" label="Projects" />
                    <x-nav-link-tech href="{{ route('my-tasks.index') }}" :active="request()->routeIs('my-tasks.*')" icon="check" label="My Tasks" />
                    <x-nav-link-tech href="{{ route('standups.index') }}" :active="request()->routeIs('standups.*')" icon="zap" label="Stand-ups" />

                    @can('manage-users')
                    <p class="px-3 text-[10px] font-bold text-slate-600 uppercase tracking-[0.2em] mb-4 mt-8">Admin</p>
                    <x-nav-link-tech href="{{ route('employees.index') }}" :active="request()->routeIs('employees.*')" icon="users" label="Team" />
                    <x-nav-link-tech href="{{ route('admin.workload') }}" :active="request()->routeIs('admin.workload')" icon="chart" label="Workload" />
                    @endcan
                </nav>

                <!-- Profile Area -->
                @auth
                <div class="p-4 border-t border-white/5">
                    <div class="flex items-center gap-3 px-2 py-2 rounded-xl bg-white/5 border border-white/5 hover:border-white/10 transition group">
                        <div class="w-8 h-8 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold text-xs group-hover:bg-indigo-500/20 transition">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] text-slate-500 truncate uppercase tracking-widest">{{ Auth::user()->role }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-slate-600 hover:text-red-400 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endauth
            </aside>

            <!-- Main -->
            <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
                
                <!-- Header -->
                <header class="h-16 flex items-center justify-between px-6 border-b border-white/5 bg-[#020617]/50 backdrop-blur-xl sticky top-0 z-30">
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = true" class="md:hidden text-slate-500 hover:text-white transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>
                        <h2 class="text-sm font-bold text-white tracking-tight">
                            @if(isset($header))
                                {{ $header }}
                            @endif
                        </h2>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Live System</span>
                        </div>
                    </div>
                </header>

                <!-- Content -->
                <main class="flex-1 overflow-y-auto custom-scrollbar bg-transparent">
                    <div class="max-w-[1600px] mx-auto p-6 lg:p-10">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>