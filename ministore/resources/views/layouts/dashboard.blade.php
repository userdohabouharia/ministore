<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Tableau de bord')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        /* Sidebar animations */
        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .sidebar-enter {
            animation: slideInLeft 0.3s ease-out forwards;
        }
        
        .nav-item {
            @apply relative overflow-hidden transition-all duration-300 rounded-lg mx-2;
        }
        
        .nav-item::before {
            content: '';
            @apply absolute inset-0 bg-white bg-opacity-10 -translate-x-full transition-transform duration-300;
        }
        
        .nav-item:hover::before {
            @apply translate-x-0;
        }
        
        .active-nav {
            @apply bg-gradient-to-r from-white/10 to-transparent border-l-4 border-white shadow-lg;
        }
        
        .active-nav .nav-icon {
            @apply transform scale-110 text-white;
        }
        
        .nav-icon {
            @apply transition-all duration-300 text-white/80;
        }
        
        .nav-text {
            @apply transition-all duration-300 font-medium;
        }
        
        .nav-item:hover .nav-icon {
            @apply text-white transform scale-110;
        }
        
        .nav-item:hover .nav-text {
            @apply text-white;
        }
        
        /* Content animations */
        .content-enter {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        /* Custom scrollbar */
        .sidebar-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-scrollbar::-webkit-scrollbar-thumb {
            @apply bg-white/20 rounded-full;
        }
        
        .sidebar-scrollbar::-webkit-scrollbar-track {
            @apply bg-transparent;
        }
        
        /* Notification badge */
        .notification-badge {
            @apply absolute right-2 top-1/2 -translate-y-1/2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center transform transition-all duration-300 scale-0 group-hover:scale-100;
        }
        
        /* Dropdown menu */
        .dropdown-enter-active, .dropdown-leave-active {
            transition: all 0.3s ease;
        }
        
        .dropdown-enter-from, .dropdown-leave-to {
            opacity: 0;
            transform: translateY(-10px);
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-gray-50 to-gray-100 text-gray-800 min-h-screen flex">
    <!-- Loading overlay -->
    <div id="loading" class="fixed inset-0 bg-white/90 dark:bg-gray-900/90 z-50 flex items-center justify-center transition-opacity duration-500">
        <div class="text-center">
            <div class="w-16 h-16 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin mx-auto"></div>
            <p class="mt-4 text-gray-600 dark:text-gray-400 font-medium">Chargement du tableau de bord...</p>
        </div>
    </div>
    
    <!-- Mobile menu button -->
    <div class="fixed bottom-6 right-6 z-40 md:hidden">
        <button id="mobile-menu-button" class="bg-indigo-600 text-white p-4 rounded-full shadow-xl hover:bg-indigo-700 transition-all duration-300 transform hover:scale-110">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>
    
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-gradient-to-b from-indigo-600 to-indigo-800 text-white transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
        <!-- Logo -->
        <div class="p-4 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center">
                    <i class="fas fa-store text-indigo-600 text-xl"></i>
                </div>
                <span class="text-lg font-bold">
                    {{ config('app.name') }}
                </span>
            </div>
            <button id="close-sidebar" class="md:hidden text-white/70 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4">
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-indigo-700' : 'hover:bg-indigo-700/50' }} transition-colors duration-200">
                    <i class="fas fa-tachometer-alt w-6 text-center"></i>
                    <span class="ml-3">Tableau de bord</span>
                </a>
                
                <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('products.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700/50' }} transition-colors duration-200">
                    <i class="fas fa-box w-6 text-center"></i>
                    <span class="ml-3">Produits</span>
                </a>
                
                <a href="{{ route('categories.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700/50' }} transition-colors duration-200">
                    <i class="fas fa-tags w-6 text-center"></i>
                    <span class="ml-3">Catégories</span>
                </a>
                
                <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('orders.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700/50' }} transition-colors duration-200">
                    <i class="fas fa-shopping-cart w-6 text-center"></i>
                    <span class="ml-3">Commandes</span>
                </a>
                
                <a href="{{ route('customers.index') }}" class="flex items-center px-4 py-3 text-sm font-medium {{ request()->routeIs('customers.*') ? 'bg-indigo-700' : 'hover:bg-indigo-700/50' }} transition-colors duration-200">
                    <i class="fas fa-users w-6 text-center"></i>
                    <span class="ml-3">Clients</span>
                </a>
            </div>
            
            <div class="mt-8 pt-4 border-t border-white/10 px-4">
                <a href="#" class="flex items-center px-2 py-2 text-sm font-medium text-white/80 hover:text-white transition-colors duration-200">
                    <i class="fas fa-cog w-6 text-center"></i>
                    <span class="ml-3">Paramètres</span>
                </a>
                
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-2 py-2 text-sm font-medium text-white/80 hover:text-white transition-colors duration-200">
                        <i class="fas fa-sign-out-alt w-6 text-center"></i>
                        <span class="ml-3">Déconnexion</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    </aside>
    
    <!-- Main content area -->
    <div class="flex-1 flex flex-col md:pl-64 min-h-screen">
        <!-- Top navigation -->
        <header class="bg-white shadow-sm border-b border-gray-200 z-20">
            <div class="flex items-center justify-between px-4 py-3">
                <!-- Left side: Menu button and page title -->
                <div class="flex items-center">
                    <button id="toggle-sidebar" class="text-gray-500 hover:text-gray-600 focus:outline-none rounded-md p-1.5 mr-2 md:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-bold text-gray-800">
                        @yield('title', 'Tableau de bord')
                    </h2>
                </div>
                
                <!-- Right side: User menu -->
                <div class="flex items-center">
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="flex items-center max-w-xs rounded-full focus:outline-none" 
                                id="user-menu">
                            <div class="h-9 w-9 rounded-full bg-indigo-600 flex items-center justify-center text-white font-medium">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden md:inline-block ml-2 text-sm font-medium text-gray-700">
                                {{ Auth::user()->name }}
                            </span>
                        </button>
                        
                        <!-- Dropdown menu -->
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <div class="py-1">
                                <a href="{{ route('profile.edit') }}" 
                                   class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Mon profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        Déconnexion
                                        <span>Déconnexion</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page content -->
        <main class="flex-1 overflow-y-auto focus:outline-none bg-gradient-to-br from-gray-50 to-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <!-- Flash messages -->
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm transform transition-all duration-300 hover:shadow-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-700">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm transform transition-all duration-300 hover:shadow-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-500"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    {{ $errors->count() > 1 ? 'Il y a ' . $errors->count() . ' erreurs dans le formulaire' : 'Il y a une erreur dans le formulaire' }}
                                </h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                <!-- Page content -->
                <div class="content-enter">
                    @yield('content')
                </div>
            </div>
        </main>
        
        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Contenu vide -->
            </div>
        </footer>
    </div>
</div>

<!-- Back to top button -->
<button id="back-to-top" class="fixed bottom-8 right-8 bg-indigo-600 text-white p-3 rounded-full shadow-xl hover:bg-indigo-700 transition-all duration-300 opacity-0 invisible transform translate-y-4 z-40">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
    // Gestion du menu mobile
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const toggleSidebarButton = document.getElementById('toggle-sidebar');
        const closeSidebarButton = document.getElementById('close-sidebar');
        const sidebar = document.getElementById('sidebar');
        const loading = document.getElementById('loading');
        
        // Afficher/masquer la sidebar sur mobile
        function toggleSidebar() {
            if (sidebar) {
                sidebar.classList.toggle('-translate-x-full');
                document.body.classList.toggle('overflow-hidden');
            }
        }
        
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', toggleSidebar);
        }
        
        if (toggleSidebarButton) {
            toggleSidebarButton.addEventListener('click', toggleSidebar);
        }
        
        // Fermer la sidebar
        if (closeSidebarButton && sidebar) {
            closeSidebarButton.addEventListener('click', function() {
                sidebar.classList.add('-translate-x-full');
                document.body.classList.remove('overflow-hidden');
            });
        }
        
        // Cacher l'écran de chargement
        if (loading) {
            // Simuler un chargement pour l'exemple
            setTimeout(function() {
                loading.style.opacity = '0';
                setTimeout(function() {
                    loading.style.display = 'none';
                }, 500);
            }, 1000);
        }
        
        // Gestion du bouton de retour en haut
        const backToTopButton = document.getElementById('back-to-top');
        if (backToTopButton) {
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.remove('opacity-0', 'invisible', 'translate-y-4');
                    backToTopButton.classList.add('opacity-100', 'visible', 'translate-y-0');
                } else {
                    backToTopButton.classList.remove('opacity-100', 'visible', 'translate-y-0');
                    backToTopButton.classList.add('opacity-0', 'invisible', 'translate-y-4');
                }
            });
            
            backToTopButton.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
        
        // Animation au chargement de la page
        const animateOnScroll = function() {
            const elements = document.querySelectorAll('.animate-on-scroll');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if (elementPosition < screenPosition) {
                    element.classList.add('animate-fadeInUp');
                }
            });
        };
        
        // Détecter le scroll pour les animations
        window.addEventListener('scroll', animateOnScroll);
        
        // Désactiver le bouton de soumission du formulaire après le clic
        document.addEventListener('submit', function(e) {
            const form = e.target;
            const submitButton = form.querySelector('button[type="submit"]');
            
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Traitement...';
            }
        });
    });
    
    // Gestion des onglets
    function openTab(evt, tabName) {
        const tabContents = document.getElementsByClassName('tab-content');
        for (let i = 0; i < tabContents.length; i++) {
            tabContents[i].classList.add('hidden');
        }
        
        const tabButtons = document.getElementsByClassName('tab-button');
        for (let i = 0; i < tabButtons.length; i++) {
            tabButtons[i].classList.remove('border-indigo-500', 'text-indigo-600');
            tabButtons[i].classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        }
        
        document.getElementById(tabName).classList.remove('hidden');
        evt.currentTarget.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
        evt.currentTarget.classList.add('border-indigo-500', 'text-indigo-600');
    }
    
    // Initialisation des tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggers = document.querySelectorAll('[data-tooltip]');
        
        tooltipTriggers.forEach(trigger => {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip hidden md:block absolute z-50 px-3 py-1.5 text-xs font-medium text-white bg-gray-900 rounded-md shadow-lg whitespace-nowrap';
            tooltip.textContent = trigger.getAttribute('data-tooltip');
            
            // Positionnement du tooltip
            const updateTooltipPosition = () => {
                const rect = trigger.getBoundingClientRect();
                tooltip.style.top = `${rect.top - 35}px`;
                tooltip.style.left = `${rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2)}px`;
            };
            
            // Afficher/masquer le tooltip
            trigger.addEventListener('mouseenter', () => {
                document.body.appendChild(tooltip);
                updateTooltipPosition();
                tooltip.classList.remove('opacity-0');
                tooltip.classList.add('opacity-100');
                
                // Mettre à jour la position lors du redimensionnement
                window.addEventListener('resize', updateTooltipPosition);
            });
            
            trigger.addEventListener('mouseleave', () => {
                tooltip.classList.add('opacity-0');
                setTimeout(() => {
                    if (document.body.contains(tooltip)) {
                        document.body.removeChild(tooltip);
                    }
                }, 200);
                
                // Nettoyer l'écouteur d'événements
                window.removeEventListener('resize', updateTooltipPosition);
            });
            
            // Pour les appareils tactiles
            trigger.addEventListener('click', (e) => {
                if (window.innerWidth < 768) {
                    e.preventDefault();
                    const wasActive = tooltip.classList.contains('opacity-100');
                    
                    // Masquer tous les autres tooltips
                    document.querySelectorAll('.tooltip').forEach(t => {
                        if (t !== tooltip) {
                            t.classList.remove('opacity-100');
                            t.classList.add('opacity-0');
                        }
                    });
                    
                    if (wasActive) {
                        tooltip.classList.remove('opacity-100');
                        tooltip.classList.add('opacity-0');
                    } else {
                        document.body.appendChild(tooltip);
                        updateTooltipPosition();
                        tooltip.classList.remove('opacity-0');
                        tooltip.classList.add('opacity-100');
                    }
                }
            });
        });
    });
    
    // Fermer les menus déroulants en cliquant à l'extérieur
    document.addEventListener('click', function(event) {
        if (!event.target.matches('.dropdown-button') && !event.target.closest('.dropdown-menu')) {
            const dropdowns = document.getElementsByClassName('dropdown-menu');
            for (let i = 0; i < dropdowns.length; i++) {
                const openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
    });
</script>

@stack('scripts')
</body>
</html>
