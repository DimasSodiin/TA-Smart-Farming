<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - IoT FieldMonitor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="font-sans antialiased flex items-center justify-center min-h-screen relative overflow-hidden">

    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?q=80&w=1770&auto=format&fit=crop" 
             class="w-full h-full object-cover" 
             alt="Background Farm">
    </div>

    <div class="absolute inset-0 z-0 bg-white/30 dark:bg-dark-900/80 backdrop-blur-[3px] transition-colors duration-300"></div>

    <div class="relative z-10 w-full max-w-md p-6">
        
        <div class="flex justify-center mb-8 gap-3 items-center animate-fade-in-down">
            <i class="fa-solid fa-seedling text-primary-600 dark:text-primary-500 text-4xl drop-shadow-lg"></i>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white tracking-tight drop-shadow-md">FieldMonitor</h1>
        </div>

        <div class="bg-white/90 dark:bg-dark-800/90 border border-white/50 dark:border-dark-700/50 rounded-2xl shadow-2xl p-8 relative overflow-hidden backdrop-blur-md transition-colors duration-300">
            
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-1 text-center">Welcome Back!</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 text-center mb-8">Masuk untuk mengelola dashboard IoT.</p>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                
                <div class="mb-5">
                    <label for="email" class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-envelope text-gray-400 dark:text-gray-500 group-focus-within:text-primary-500 transition"></i>
                        </div>
                        <input type="email" name="email" id="email" required autofocus
                            class="w-full bg-gray-50 dark:bg-dark-900/50 border border-gray-300 dark:border-dark-600 rounded-lg py-3 pl-10 pr-3 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-600 focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition shadow-inner"
                            placeholder="admin@iot.com">
                    </div>
                </div>

                <div class="mb-8">
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Password</label>
                    </div>
                    
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-lock text-gray-400 dark:text-gray-500 group-focus-within:text-primary-500 transition"></i>
                        </div>
                        
                        <input type="password" name="password" id="password" required
                            class="w-full bg-gray-50 dark:bg-dark-900/50 border border-gray-300 dark:border-dark-600 rounded-lg py-3 pl-10 pr-10 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-600 focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500 transition shadow-inner"
                            placeholder="••••••••">

                        <button type="button" onclick="togglePassword()" 
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-gray-500 hover:text-primary-500 focus:outline-none transition p-1 rounded-md">
                            <i id="eye-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>

                    @error('email')
                        <p class="text-red-500 dark:text-red-400 text-xs mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit" 
                    class="w-full bg-primary-600 hover:bg-primary-700 dark:hover:bg-primary-500 text-white font-bold py-3 rounded-lg transition transform active:scale-95 shadow-lg shadow-primary-500/25 flex items-center justify-center gap-2">
                    Masuk Dashboard <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>

        <p class="text-center text-gray-200 dark:text-gray-400 text-xs mt-8 drop-shadow-md">
            &copy; {{ date('Y') }} IoT FieldMonitor System. All rights reserved.
        </p>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text'; 
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash'); 
            } else {
                passwordInput.type = 'password'; 
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye'); 
            }
        }
    </script>

</body>
</html>