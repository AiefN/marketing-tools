<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Marketing Tools') - Remotion Studio Laravel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased min-h-screen flex flex-col selection:bg-blue-100 selection:text-blue-900">

    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30 transition-all shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 flex items-center justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 transition hover:opacity-90">
                    <span class="w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-700 to-indigo-600 text-white flex items-center justify-center font-black text-sm shadow-sm ring-1 ring-black/5">
                        M
                    </span>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-slate-900 text-sm tracking-tight leading-none">
                            Marketing Tools
                        </span>
                        <span class="text-[10px] font-medium text-slate-400 mt-0.5 leading-none">
                            Remotion Studio Engine
                        </span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1 p-1 bg-slate-100/80 rounded-xl border border-slate-200/70 text-xs">
                    <a href="{{ route('dashboard') }}" 
                       class="{{ request()->routeIs('dashboard') ? 'bg-white text-blue-600 font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-medium hover:bg-white/50' }} px-3.5 py-1.5 rounded-lg transition">
                        Dashboard
                    </a>
                    <a href="{{ route('videos.create') }}" 
                       class="{{ request()->routeIs('videos.create') ? 'bg-white text-blue-600 font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-medium hover:bg-white/50' }} px-3.5 py-1.5 rounded-lg transition">
                        Buat Video
                    </a>
                    <a href="{{ route('videos.index') }}" 
                       class="{{ request()->routeIs('videos.index') ? 'bg-white text-blue-600 font-bold shadow-xs' : 'text-slate-600 hover:text-slate-900 font-medium hover:bg-white/50' }} px-3.5 py-1.5 rounded-lg transition">
                        Riwayat Video
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-block text-[10px] font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-200/70 font-mono tracking-wider">
                    Remotion Engine Active
                </span>
                <a href="{{ route('videos.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all shadow-sm shadow-blue-500/20 active:scale-[0.99] flex items-center gap-1.5">
                    + Buat Video
                </a>
            </div>
        </div>

        <div class="flex md:hidden border-t border-slate-100 px-4 py-2 space-x-2 text-xs overflow-x-auto bg-slate-50/90">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200' : 'text-slate-600' }} px-3 py-1 rounded-md">Dashboard</a>
            <a href="{{ route('videos.create') }}" class="{{ request()->routeIs('videos.create') ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200' : 'text-slate-600' }} px-3 py-1 rounded-md">Buat Video</a>
            <a href="{{ route('videos.index') }}" class="{{ request()->routeIs('videos.index') ? 'bg-white text-blue-600 font-bold shadow-xs border border-slate-200' : 'text-slate-600' }} px-3 py-1 rounded-md">Riwayat Video</a>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 space-y-8">
        @yield('content')
    </main>

    <footer class="bg-white/70 border-t border-slate-200/80 py-5 text-center text-xs text-slate-500">
        Marketing Tools &copy; {{ date('Y') }} &mdash; Remotion Studio Engine Laravel
    </footer>

</body>
</html>
