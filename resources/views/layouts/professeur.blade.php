<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Espace Enseignant - Éco-Manage</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    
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
</head>
<body class="h-full bg-slate-50/50" x-data="{ sidebarOpen: false }">
    <div class="min-h-full">
        <!-- Sidebar Desktop -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col bg-slate-900 shadow-xl border-r border-slate-800">
            <div class="flex h-20 shrink-0 items-center px-8 bg-slate-950">
                <span class="text-2xl font-bold text-white font-title tracking-wide">🏫 Espace Prof</span>
            </div>
            <div class="flex flex-col flex-1 overflow-y-auto px-6 py-6 justify-between">
                <nav class="space-y-1.5">
                    <div class="px-4 py-3 mb-6 bg-slate-800/50 rounded-2xl border border-slate-700/30">
                        <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">Connecté en tant que</p>
                        <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-indigo-400 font-semibold mt-0.5">{{ Auth::user()->professeur->specialite ?? 'Professeur' }}</p>
                    </div>

                    <a href="{{ route('professeur.notes.index') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-white bg-slate-800 transition-all">
                        <span class="mr-3 text-lg">📝</span> Saisie des notes
                    </a>
                    <a href="{{ route('professeur.absences.create') }}" class="group flex items-center px-4 py-3.5 text-sm font-semibold rounded-xl text-slate-300 hover:bg-slate-800 hover:text-white transition-all">
                        <span class="mr-3 text-lg">⚠️</span> Signaler Absence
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
                <div class="text-xl font-bold font-title text-slate-900">🏫 Espace Prof</div>
            </div>

            <!-- Contenu -->
            <main class="flex-1 py-8 px-6 lg:px-10">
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
