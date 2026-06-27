<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration - Éco-Manage</title>
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Alpine.js & Tailwind (pour les démos, WAMP utilisera les assets compilés) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        title: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-title {
            font-family: 'Outfit', sans-serif;
        }
    </style>
</head>
<body class="h-full" x-data="{ sidebarOpen: false }">
    <div class="min-h-full">
        <!-- Sidebar pour Mobile -->
        <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/80" x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
            <div class="fixed inset-0 flex">
                <div class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-slate-900 pt-5 pb-4" x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full">
                    <div class="flex shrink-0 items-center px-6">
                        <span class="text-2xl font-bold text-white font-title tracking-wide">🏫 Éco-Manage</span>
                    </div>
                    <nav class="mt-8 h-full overflow-y-auto px-4 space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-white bg-slate-800">Tableau de bord</a>
                        <a href="{{ route('admin.users.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">Utilisateurs</a>
                        <a href="{{ route('admin.classes.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">Classes</a>
                        <a href="{{ route('admin.matieres.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">Matières</a>
                        <a href="{{ route('admin.eleves.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">Élèves</a>
                        <a href="{{ route('admin.emplois-du-temps.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">Emplois du temps</a>
                        <a href="{{ route('admin.annonces.index') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">Annonces</a>
                        <a href="{{ route('admin.rapports') }}" class="group flex items-center px-4 py-3 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white">Rapports & Bulletins</a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Sidebar Statique pour Desktop -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col bg-slate-900 shadow-xl border-r border-slate-800">
            <div class="flex h-20 shrink-0 items-center px-8 bg-slate-950">
                <span class="text-2xl font-bold text-white font-title tracking-wide">🏫 Éco-Manage</span>
            </div>
            <div class="flex flex-col flex-1 overflow-y-auto px-6 py-6 justify-between">
                <nav class="space-y-1.5">
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-white bg-slate-800 transition-all">
                        <span class="mr-3">📊</span> Tableau de bord
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3">👥</span> Utilisateurs
                    </a>
                    <a href="{{ route('admin.classes.index') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3">📦</span> Classes
                    </a>
                    <a href="{{ route('admin.matieres.index') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3">📖</span> Matières
                    </a>
                    <a href="{{ route('admin.eleves.index') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3">🎓</span> Élèves
                    </a>
                    <a href="{{ route('admin.emplois-du-temps.index') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3">📅</span> Emplois du temps
                    </a>
                    <a href="{{ route('admin.annonces.index') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3">🔔</span> Annonces
                    </a>
                    <a href="{{ route('admin.rapports') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3">📑</span> Rapports & Bulletins
                    </a>
                </nav>

                <!-- Déconnexion -->
                <div class="border-t border-slate-800 pt-6">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-rose-400 hover:bg-rose-950/30 hover:text-rose-300 transition-all">
                            <span class="mr-3">🚪</span> Se déconnecter
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Section principale -->
        <div class="lg:pl-72 flex flex-col min-h-screen">
            <!-- Navbar Mobile -->
            <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6 lg:px-8 lg:hidden">
                <button type="button" @click="sidebarOpen = true" class="-m-2.5 p-2.5 text-slate-700">
                    <span class="sr-only">Ouvrir sidebar</span>
                    <span class="text-2xl">☰</span>
                </button>
                <div class="text-xl font-bold font-title text-slate-900">🏫 Éco-Manage</div>
            </div>

            <!-- Contenu -->
            <main class="flex-1 py-8 px-6 lg:px-10">
                <!-- Notifications Success / Error -->
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center shadow-sm">
                        <span class="mr-2.5 text-lg">✅</span> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium flex items-center shadow-sm">
                        <span class="mr-2.5 text-lg">⚠️</span> {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
