<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT FieldMonitor</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="bg-gray-50 text-gray-800 dark:bg-dark-900 dark:text-gray-300 font-sans antialiased transition-colors duration-300">

    <nav class="bg-white border-b border-gray-200 dark:bg-dark-800 dark:border-dark-700 sticky top-0 z-50 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-seedling text-primary-600 dark:text-primary-500 text-xl"></i>
                    <span class="font-bold text-xl text-gray-900 dark:text-white tracking-tight">FieldMonitor</span>
                </div>
                
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-primary-600 dark:bg-dark-700 dark:text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-dark-700 dark:hover:text-white' }}">Dashboard</a>
                    <a href="{{ route('analytic') }}" class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('analytic') ? 'bg-gray-100 text-primary-600 dark:bg-dark-700 dark:text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-dark-700 dark:hover:text-white' }}">Analytic</a>
                    <a href="{{ route('logs') }}" class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('logs') ? 'bg-gray-100 text-primary-600 dark:bg-dark-700 dark:text-white' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-dark-700 dark:hover:text-white' }}">Logs</a>
                </div>

                <div class="hidden md:flex items-center gap-6">
                    
                    <div class="text-right leading-tight border-r border-gray-300 dark:border-dark-700 pr-6">
                        <p id="realtime-clock" class="text-gray-900 dark:text-white text-sm font-bold min-w-[40px] text-right">--:--</p>
                        <p id="realtime-date" class="text-xs text-gray-500 dark:text-gray-500">...</p>
                    </div>
                    
                    <div class="relative">
                        <button id="user-menu-button" class="flex items-center gap-3 focus:outline-none group p-1.5 rounded-full hover:bg-gray-100 dark:hover:bg-dark-700/50 transition duration-200 border border-transparent">
                            <div class="text-right hidden lg:block">
                                <p class="text-sm font-medium text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 transition">{{ Auth::user()->name ?? 'User' }}</p>
                                <p class="text-[10px] uppercase tracking-wider text-gray-500">Administrator</p>
                            </div>
                            <div class="w-9 h-9 rounded-full bg-gray-200 dark:bg-dark-700 flex items-center justify-center border border-gray-300 dark:border-dark-600 shadow-sm">
                                <i class="fa-solid fa-user text-sm text-gray-500 dark:text-gray-300"></i>
                            </div>
                            <i class="fa-solid fa-chevron-down text-xs text-gray-500 ml-1 group-hover:text-primary-600 transition-transform duration-200" id="chevron-icon"></i>
                        </button>
                        
                        <div id="user-menu-dropdown" class="hidden absolute right-0 mt-3 w-64 bg-white dark:bg-dark-800 rounded-xl shadow-2xl py-2 ring-1 ring-black ring-opacity-5 border border-gray-100 dark:border-dark-700 z-50 origin-top-right">
                            
                            <div class="px-5 py-3 border-b border-gray-100 dark:border-dark-700/50">
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Signed in as</p>
                                <p class="text-sm text-gray-900 dark:text-white font-bold truncate">{{ Auth::user()->email ?? '' }}</p>
                            </div>

                            <div class="py-2 space-y-1">
                                <a href="{{ route('settings') }}" class="flex items-center px-5 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 dark:hover:text-white transition group">
                                    <i class="fa-solid fa-gear w-6 text-gray-400 group-hover:text-primary-500 transition text-left"></i> 
                                    <span>Settings Account</span>
                                </a>

                                <button id="theme-toggle-desktop" class="w-full flex items-center justify-between px-5 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700 dark:hover:text-white transition group">
                                    <div class="flex items-center">
                                        <i class="fa-solid fa-moon w-6 text-gray-400 group-hover:text-primary-500 transition text-left"></i> 
                                        <span>Mode Gelap</span>
                                    </div>
                                    <div>
                                        <i id="theme-toggle-icon" class="fa-solid fa-toggle-off text-2xl text-gray-300 transition duration-300"></i>
                                    </div>
                                </button>
                            </div>

                            <div class="border-t border-gray-100 dark:border-dark-700/50 my-1"></div>

                            <form method="POST" action="{{ route('logout') }}" class="px-2 pb-2">
                                @csrf
                                <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm font-medium text-red-500 dark:text-red-400 rounded-lg hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors group">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-6 transition-transform group-hover:translate-x-1 text-left"></i> 
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-500 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white focus:outline-none p-2">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-dark-800 border-t border-gray-200 dark:border-dark-700">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">Dashboard</a>
                <a href="{{ route('analytic') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">Analytic</a>
                <a href="{{ route('logs') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">Logs</a>
                
                <button id="theme-toggle-mobile" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-md text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-700">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-palette w-6"></i> Ganti Tema</span>
                    <span>
                        <i id="icon-sun-mobile" class="hidden fa-solid fa-sun text-yellow-500"></i>
                        <i id="icon-moon-mobile" class="hidden fa-solid fa-moon text-gray-400"></i>
                    </span>
                </button>
            </div>
            
            <div class="pt-4 pb-4 border-t border-gray-200 dark:border-dark-700">
                <div class="flex items-center px-5 mb-3">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-dark-600 flex items-center justify-center">
                            <i class="fa-solid fa-user text-gray-500 dark:text-gray-300"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium leading-none text-gray-900 dark:text-white">{{ Auth::user()->name ?? 'User' }}</div>
                        <div class="text-sm font-medium leading-none text-gray-500 mt-1">{{ Auth::user()->email ?? '' }}</div>
                    </div>
                </div>
                <div class="px-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-3 py-2 rounded-md text-base font-medium text-red-500 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-dark-700 transition">
                            <i class="fa-solid fa-right-from-bracket w-6"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script>
        // --- LOGIKA GANTI TEMA (METODE SWAP CLASS) ---
        function updateThemeIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            
            // 1. Ambil Elemen Ikon Desktop (Cuma 1 ikon sekarang)
            const toggleIcon = document.getElementById('theme-toggle-icon');

            // 2. Ambil Elemen Ikon Mobile (Sun/Moon)
            const iconSunMob = document.getElementById('icon-sun-mobile');
            const iconMoonMob = document.getElementById('icon-moon-mobile');

            if (isDark) {
                // --- JIKA MODE GELAP ---
                
                // Desktop: Ubah jadi Saklar ON (Hijau)
                if(toggleIcon) {
                    toggleIcon.classList.remove('fa-toggle-off', 'text-gray-300'); // Hapus baju lama
                    toggleIcon.classList.add('fa-toggle-on', 'text-primary-500');  // Pakai baju baru
                }

                // Mobile: Tampilkan Bulan
                if(iconSunMob) iconSunMob.classList.add('hidden');
                if(iconMoonMob) iconMoonMob.classList.remove('hidden');

            } else {
                // --- JIKA MODE TERANG ---

                // Desktop: Ubah jadi Saklar OFF (Abu)
                if(toggleIcon) {
                    toggleIcon.classList.remove('fa-toggle-on', 'text-primary-500');
                    toggleIcon.classList.add('fa-toggle-off', 'text-gray-300');
                }

                // Mobile: Tampilkan Matahari
                if(iconSunMob) iconSunMob.classList.remove('hidden');
                if(iconMoonMob) iconMoonMob.classList.add('hidden');
            }
        }

        function toggleTheme() {
            // Cek kondisi saat ini lalu balik
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
            updateThemeIcons();
        }

        // Event Listeners
        const btnDesktop = document.getElementById('theme-toggle-desktop');
        const btnMobile = document.getElementById('theme-toggle-mobile');

        if(btnDesktop) btnDesktop.addEventListener('click', (e) => {
            e.stopPropagation(); // Mencegah dropdown tertutup saat switch diklik
            toggleTheme();
        });
        
        if(btnMobile) btnMobile.addEventListener('click', () => {
            toggleTheme();
        });

        // Jalankan sekali saat load
        updateThemeIcons();


        // --- LOGIKA JAM REALTIME ---
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
            const dateString = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
            
            const clockEl = document.getElementById('realtime-clock');
            const dateEl = document.getElementById('realtime-date');
            
            if(clockEl) clockEl.innerText = timeString.replace('.', ':');
            if(dateEl) dateEl.innerText = dateString;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // --- LOGIKA MENU MOBILE & DROPDOWN ---
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const userBtn = document.getElementById('user-menu-button');
        const userDropdown = document.getElementById('user-menu-dropdown');
        const chevron = document.getElementById('chevron-icon');

        if(mobileBtn && mobileMenu){
            mobileBtn.addEventListener('click', () => { mobileMenu.classList.toggle('hidden'); });
        }

        if(userBtn && userDropdown){
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation(); 
                userDropdown.classList.toggle('hidden');
                if(!userDropdown.classList.contains('hidden')){
                    chevron.style.transform = 'rotate(180deg)';
                } else {
                    chevron.style.transform = 'rotate(0deg)';
                }
            });
            window.addEventListener('click', (e) => {
                if (!userBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                    if(chevron) chevron.style.transform = 'rotate(0deg)';
                }
            });
        }
    </script>
</body>
</html>