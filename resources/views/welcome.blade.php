<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Système de Gestion Scolaire</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1e3a5f',
                        secondary: '#f9fafb',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="antialiased font-sans text-gray-800 bg-white">

    @php
        try { $countEleves = \App\Models\Eleve::count(); } catch (\Exception $e) { $countEleves = 0; }
        try { $countProfs = \App\Models\Professeur::count(); } catch (\Exception $e) { $countProfs = 0; }
        try { $countClasses = \App\Models\Classe::count(); } catch (\Exception $e) { $countClasses = 0; }
        try { $countMatieres = \App\Models\Matiere::count(); } catch (\Exception $e) { $countMatieres = 0; }
    @endphp

    <!-- 1. NAVBAR -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo & Nom -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary flex items-center justify-center rounded-lg shadow-md">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                    </div>
                    <span class="text-xl font-bold text-primary tracking-tight">Eco-Manage</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#fonctionnalites" class="text-sm font-medium text-gray-500 hover:text-primary transition-colors">Fonctionnalités</a>
                    <a href="#roles" class="text-sm font-medium text-gray-500 hover:text-primary transition-colors">Profils</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-[#162a45] transition-all shadow-lg shadow-primary/20">Tableau de bord</a>
                        @else
                            <a href="{{ route('login') }}" class="px-6 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-[#162a45] transition-all shadow-lg shadow-primary/20">Se connecter</a>
                        @endauth
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-gray-500 hover:text-primary focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!mobileMenuOpen"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="mobileMenuOpen" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l18 18"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div class="md:hidden bg-white border-b border-gray-100 py-4" x-show="mobileMenuOpen" x-cloak @click.away="mobileMenuOpen = false">
            <div class="flex flex-col gap-4 px-4">
                <a href="#fonctionnalites" @click="mobileMenuOpen = false" class="text-base font-medium text-gray-600">Fonctionnalités</a>
                <a href="#roles" @click="mobileMenuOpen = false" class="text-base font-medium text-gray-600">Profils</a>
                <a href="{{ route('login') }}" class="w-full py-3 bg-primary text-white text-center font-bold rounded-lg">Se connecter</a>
            </div>
        </div>
    </nav>

    <!-- 2. SECTION HERO -->
    <section class="relative min-h-[80vh] flex items-center bg-gradient-to-br from-[#1e3a5f] to-[#162a45] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-center lg:text-left">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                        Système de Gestion Scolaire
                    </h1>
                    <p class="mt-6 text-lg md:text-xl text-gray-300 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Gérez facilement vos élèves, professeurs, notes et absences en un seul endroit. Une plateforme intuitive pour piloter l'avenir de votre établissement.
                    </p>
                    <div class="mt-10 flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-primary font-bold rounded-xl hover:bg-gray-100 transition-all shadow-2xl flex items-center justify-center gap-2">
                            Accéder à l'application
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                        </a>
                        <a href="#fonctionnalites" class="px-8 py-4 border border-white/30 text-white font-bold rounded-xl hover:bg-white/10 transition-all flex items-center justify-center">
                            En savoir plus
                        </a>
                    </div>
                </div>
                <div class="hidden lg:block">
                    <svg class="w-full h-auto text-white/10" viewBox="0 0 500 400" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <rect x="50" y="50" width="400" height="300" rx="20" fill="currentColor" fill-opacity="0.1"/>
                        <rect x="80" y="80" width="340" height="20" rx="4" fill="currentColor" fill-opacity="0.2"/>
                        <rect x="80" y="120" width="160" height="150" rx="10" fill="currentColor" fill-opacity="0.2"/>
                        <rect x="260" y="120" width="160" height="65" rx="10" fill="currentColor" fill-opacity="0.2"/>
                        <rect x="260" y="205" width="160" height="65" rx="10" fill="currentColor" fill-opacity="0.2"/>
                    </svg>
                </div>
            </div>
        </div>
        <!-- Background Shape -->
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-primary opacity-20 blur-[100px] rounded-full pointer-events-none"></div>
    </section>

    <!-- 3. SECTION FONCTIONNALITÉS -->
    <section id="fonctionnalites" class="py-24 bg-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary sm:text-4xl">Nos Fonctionnalités</h2>
                <div class="mt-4 w-20 h-1 bg-primary mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-4">🎓</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Gestion des élèves</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Suivi complet des dossiers élèves, inscriptions et données personnelles centralisées.</p>
                </div>
                <!-- Card 2 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-4">👨‍🏫</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Gestion des professeurs</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Affectation simplifiée aux classes et matières avec gestion des plannings de cours.</p>
                </div>
                <!-- Card 3 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-4">📝</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Notes & Évaluations</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Saisie intuitive des notes et calcul automatique des moyennes trimestrielles.</p>
                </div>
                <!-- Card 4 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-4">📅</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Emploi du temps</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Planification visuelle par classe pour une organisation sans faille de la journée.</p>
                </div>
                <!-- Card 5 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-4">🚨</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Suivi des absences</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Déclaration immédiate et gestion des justifications en temps réel pour un suivi rigoureux.</p>
                </div>
                <!-- Card 6 -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="text-3xl mb-4">📄</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Bulletins PDF</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Génération automatique des bulletins scolaires personnalisés prêts à l'impression.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SECTION STATISTIQUES -->
    <section class="bg-primary py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-center text-white/60 text-sm font-bold uppercase tracking-widest mb-12">L'école en chiffres</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-12 text-center text-white">
                <div>
                    <div class="text-5xl font-extrabold mb-2">{{ $countEleves }}</div>
                    <div class="text-sm font-medium text-white/70">Élèves inscrits</div>
                </div>
                <div>
                    <div class="text-5xl font-extrabold mb-2">{{ $countProfs }}</div>
                    <div class="text-sm font-medium text-white/70">Professeurs</div>
                </div>
                <div>
                    <div class="text-5xl font-extrabold mb-2">{{ $countClasses }}</div>
                    <div class="text-sm font-medium text-white/70">Classes</div>
                </div>
                <div>
                    <div class="text-5xl font-extrabold mb-2">{{ $countMatieres }}</div>
                    <div class="text-sm font-medium text-white/70">Matières</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SECTION RÔLES -->
    <section id="roles" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary sm:text-4xl">Un accès adapté à chaque profil</h2>
                <p class="mt-4 text-gray-500 max-w-2xl mx-auto">Chaque acteur dispose de son propre espace dédié et sécurisé.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                <div class="text-center px-4">
                    <div class="w-16 h-16 bg-blue-50 text-primary rounded-full flex items-center justify-center mx-auto mb-6 text-2xl shadow-inner">🛡️</div>
                    <h4 class="text-lg font-bold text-primary mb-3">Admin</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Pilotage global, gestion des comptes et configuration du système.</p>
                </div>
                <div class="text-center px-4">
                    <div class="w-16 h-16 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl shadow-inner">👨‍🏫</div>
                    <h4 class="text-lg font-bold text-primary mb-3">Professeur</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Saisie simplifiée des notes, suivi pédagogique et appels en classe.</p>
                </div>
                <div class="text-center px-4">
                    <div class="w-16 h-16 bg-yellow-50 text-yellow-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl shadow-inner">🎓</div>
                    <h4 class="text-lg font-bold text-primary mb-3">Élève</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Consultation des résultats, emploi du temps et actualités de l'école.</p>
                </div>
                <div class="text-center px-4">
                    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl shadow-inner">👥</div>
                    <h4 class="text-lg font-bold text-primary mb-3">Parent</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Suivi régulier du parcours scolaire, notes et absences de son enfant.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. FOOTER -->
    <footer class="bg-primary text-white pt-20 pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16 mb-16 border-b border-white/10 pb-16">
                <!-- Col 1 -->
                <div>
                    <div class="flex items-center gap-2 mb-6 text-2xl font-bold tracking-tight">
                        <span>🏫</span> Eco-Manage
                    </div>
                    <p class="text-white/60 text-sm leading-relaxed">
                        Le système de gestion scolaire nouvelle génération conçu pour simplifier la vie quotidienne des établissements d'enseignement.
                    </p>
                </div>
                <!-- Col 2 -->
                <div>
                    <h5 class="text-lg font-bold mb-6">Liens rapides</h5>
                    <ul class="space-y-4 text-sm font-medium">
                        <li><a href="#" class="text-white/60 hover:text-white transition-colors">Accueil</a></li>
                        <li><a href="{{ route('login') }}" class="text-white/60 hover:text-white transition-colors">Connexion</a></li>
                        <li><a href="#fonctionnalites" class="text-white/60 hover:text-white transition-colors">Fonctionnalités</a></li>
                        <li><a href="#roles" class="text-white/60 hover:text-white transition-colors">Profils</a></li>
                    </ul>
                </div>
                <!-- Col 3 -->
                <div>
                    <h5 class="text-lg font-bold mb-6">Informations de contact</h5>
                    <ul class="space-y-4 text-sm">
                        <li class="flex items-start gap-4">
                            <span class="text-white/50 text-lg">📍</span>
                            <span class="text-white/60">Quartier Administratif, Lomé, Togo</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <span class="text-white/50 text-lg">📞</span>
                            <span class="text-white/60">+228 90 00 00 00</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <span class="text-white/50 text-lg">✉️</span>
                            <span class="text-white/60">contact@eco-manage.tg</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="text-center text-white/40 text-xs tracking-wider">
                &copy; {{ date('Y') }} Système de Gestion Scolaire. Tous droits réservés.
            </div>
        </div>
    </footer>

</body>
</html>
