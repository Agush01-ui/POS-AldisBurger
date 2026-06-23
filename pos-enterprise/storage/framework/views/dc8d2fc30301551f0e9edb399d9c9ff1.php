<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'Laravel')); ?> - Login</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|sora:400,600" rel="stylesheet" />

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(0.5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #83d1e4 0%, #3fb6ff 100%);
        }
        .btn-gradient {
            background: linear-gradient(90deg, #a3dcff 0%, #3fb6ff 100%);
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            background: linear-gradient(90deg, #3fb6ff 0%, #a3dcff 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(63, 182, 255, 0.4);
        }
    </style>
</head>
<body class="bg-[#f7f7f7] min-h-screen flex items-center justify-center overflow-x-auto antialiased">

    <main class="w-[1440px] h-[1024px] relative bg-[#f7f7f7] overflow-hidden shrink-0 shadow-2xl rounded-2xl my-8">
        
        <section class="absolute top-0 left-0 w-[770px] h-[1024px] flex gradient-bg justify-center items-center overflow-hidden" aria-label="Welcome illustration">
            <div class="absolute w-[600px] h-[600px] bg-white/10 rounded-full -top-20 -left-20 blur-2xl pointer-events-none"></div>
            <div class="absolute w-[400px] h-[400px] bg-black/5 rounded-full -bottom-10 right-10 blur-xl pointer-events-none"></div>

            <div class="relative flex flex-col items-center justify-center w-full h-full">
                <img class="w-[700px] h-[700px] object-cover animate-float drop-shadow-2xl" 
                     alt="Marketplace welcome illustration" 
                     src="<?php echo e(asset('assets/img/28392-1.png')); ?>" 
                     onerror="this.src='https://illustrations.popsy.co/amber/work-from-home.svg'"/>
                
                <div class="flex flex-col w-[450px] items-center gap-4 p-6 absolute bottom-[100px] bg-white/20 border border-white/30 rounded-[30px_0px_30px_0px] backdrop-blur-xl shadow-2xl">
                    <div class="text-center">
                        <h2 class="font-bold text-white text-[26px] tracking-wide drop-shadow-sm">
                            Welcome to the UMKM System
                        </h2>
                        <p class="font-medium text-white/90 text-lg mt-1">
                            Login to explore
                        </p>
                    </div>
                    <div class="flex items-center gap-2 mt-2 opacity-90 animate-pulse">
                        <span class="w-3 h-3 bg-white rounded-full"></span>
                        <span class="w-12 h-2 bg-white rounded-full"></span>
                        <span class="w-3 h-3 bg-white rounded-full"></span>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="absolute w-[36%] h-[80%] top-[10%] left-[58%] bg-white rounded-[40px] border border-solid border-[#3fb6ff33] shadow-[0px_10px_60px_rgba(0,0,0,0.05)]"></div>
        
        <section class="flex flex-col w-[420px] items-start gap-10 absolute top-[200px] left-[900px] z-10">
            <div class="space-y-2">
                <h1 id="login-heading" class="font-bold text-gray-900 text-3xl tracking-tight">
                    Login your account!
                </h1>
                <p class="text-gray-500 text-sm">Please enter your credentials to access the POS terminal.</p>
            </div>
            
            <div class="flex flex-col items-start gap-8 w-full">
                
                <div class="flex items-center justify-center gap-10 w-full border-b border-gray-100" role="tablist">
                    <button type="button" id="tab-email" onclick="switchLoginMode('email')" class="flex-1 text-center font-semibold text-gray-900 text-base pb-3 border-b-2 border-[#3fb6ff] transition-all">
                        E-mail
                    </button>
                    <button type="button" id="tab-mobile" onclick="switchLoginMode('mobile')" class="flex-1 text-center font-medium text-gray-400 text-base pb-3 border-b-2 border-transparent hover:text-gray-600 transition-all">
                        Mobile Number
                    </button>
                </div>

                <div class="w-full">
                    <form class="flex flex-col gap-6 w-full" method="POST" action="<?php echo e(route('login')); ?>">
                        <?php echo csrf_field(); ?>

                        <?php if(session('success')): ?>
                            <div class="w-full bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl text-sm shadow-sm flex flex-col gap-1">
                                <span class="font-bold">✨ Selamat!</span>
                                <p><?php echo e(session('success')); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if($errors->any()): ?>
                            <div class="w-full bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl text-sm shadow-sm flex flex-col gap-1">
                                <span class="font-bold">Login Gagal:</span>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <p>• <?php echo e($error); ?></p>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>

                        <div class="flex flex-col gap-2">
                            <label id="input-container-email" for="email" class="group flex items-center gap-3 px-4 py-3.5 bg-gray-50/50 rounded-xl border border-gray-200 shadow-sm transition-all duration-300 focus-within:bg-white focus-within:border-[#3fb6ff] focus-within:ring-2 focus-within:ring-[#3fb6ff]/20">
                                <div class="text-gray-400 group-focus-within:text-[#3fb6ff] transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="<?php echo e(old('email')); ?>"
                                    placeholder="Email Address"
                                    class="w-full bg-transparent font-normal text-gray-800 placeholder-gray-400 text-base outline-none border-none focus:ring-0 p-0"
                                />
                            </label>

                            <label id="input-container-mobile" for="phone" class="hidden group flex items-center gap-3 px-4 py-3.5 bg-gray-50/50 rounded-xl border border-gray-200 shadow-sm transition-all duration-300 focus-within:bg-white focus-within:border-[#3fb6ff] focus-within:ring-2 focus-within:ring-[#3fb6ff]/20">
                                <div class="text-gray-400 group-focus-within:text-[#3fb6ff] text-base font-sans select-none">📞</div>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="text"
                                    placeholder="Mobile Number (e.g., 081234567)"
                                    class="w-full bg-transparent font-normal text-gray-800 placeholder-gray-400 text-base outline-none border-none focus:ring-0 p-0"
                                    disabled
                                />
                            </label>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="password" class="group flex items-center gap-3 px-4 py-3.5 bg-gray-50/50 rounded-xl border border-gray-200 shadow-sm transition-all duration-300 focus-within:bg-white focus-within:border-[#3fb6ff] focus-within:ring-2 focus-within:ring-[#3fb6ff]/20 relative">
                                <div class="text-gray-400 group-focus-within:text-[#3fb6ff] transition-colors duration-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    placeholder="Password"
                                    class="w-full bg-transparent font-normal text-gray-800 placeholder-gray-400 text-base outline-none border-none focus:ring-0 p-0 pr-10"
                                />
                                <button type="button" onclick="togglePasswordVisibility()" class="absolute right-4 text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <span id="eye-icon">👁️</span>
                                </button>
                            </label>
                        </div>

                        <div class="flex items-center justify-between w-full text-sm">
                            <label class="flex items-center text-gray-500 cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#3fb6ff] focus:ring-[#3fb6ff]/40 mr-2">
                                Remember me
                            </label>
                            <?php if(Route::has('password.request')): ?>
                                <a href="<?php echo e(route('password.request')); ?>" class="font-medium text-[#3fb6ff] hover:text-[#2aa5f0] hover:underline">
                                    Forgot password?
                                </a>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="w-full py-4 rounded-xl btn-gradient text-white font-semibold text-base text-center shadow-md active:scale-[0.98] transition-all cursor-pointer">
                            Continue to System
                        </button>
                    </form>

                    <div class="flex flex-col w-full items-center gap-6 mt-8">
                        <div class="flex items-center w-full gap-3 text-xs text-gray-400 uppercase tracking-wider">
                            <div class="h-[1px] bg-gray-200 flex-1"></div>
                            <span>Sign in With</span>
                            <div class="h-[1px] bg-gray-200 flex-1"></div>
                        </div>
                        
                        <div class="flex items-center justify-center gap-4 w-full">
                            <a href="<?php echo e(url('auth/google')); ?>" class="flex items-center justify-center gap-3 w-1/2 py-3 px-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 shadow-sm group">
                                <svg class="w-5 h-5 transition-transform duration-200 group-hover:scale-105" viewBox="0 0 24 24">
                                    <path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0 1 12 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3.0A11.957 11.957 0 0 0 12 0C7.33 0 3.31 2.51 1.157 6.227l4.11 3.538z"/>
                                    <path fill="#FBBC05" d="M1.157 6.227A11.892 11.892 0 0 0 0 12c0 2.055.523 4.0 1.445 5.71l4.173-3.418a7.033 7.033 0 0 1-.352-2.292c0-.796.13-1.562.37-2.274L1.157 6.227z"/>
                                    <path fill="#4285F4" d="M12 24c3.24 0 5.97-1.08 7.96-2.91l-3.83-3.15c-1.12.75-2.55 1.15-4.13 1.15-3.18 0-5.87-2.15-6.83-5.06l-4.174 3.42A11.957 11.957 0 0 0 12 24z"/>
                                    <path fill="#34A853" d="M23.74 10.286H12v4.543h6.73c-.29 1.53-1.46 2.83-2.77 3.71l3.83 3.15C22.03 19.64 24 16.27 24 12c0-.61-.06-1.2-.17-1.714z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600 group-hover:text-gray-800">Google</span>
                            </a>

                            <a href="<?php echo e(url('auth/facebook')); ?>" class="flex items-center justify-center gap-3 w-1/2 py-3 px-4 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 shadow-sm group">
                                <svg class="w-5 h-5 text-[#1877F2] transition-transform duration-200 group-hover:scale-105" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-600 group-hover:text-gray-800">Facebook</span>
                            </a>
                        </div>

                        <p class="font-normal text-sm text-center text-gray-500 mt-2">
                            Don't have an account? 
                            <a href="<?php echo e(route('register')); ?>" class="font-semibold text-[#3fb6ff] hover:text-[#2aa5f0] hover:underline">
                                Sign up
                            </a>
                        </p>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerText = '🙈';
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerText = '👁️';
            }
        }

        function switchLoginMode(mode) {
            const tabEmail = document.getElementById('tab-email');
            const tabMobile = document.getElementById('tab-mobile');
            const containerEmail = document.getElementById('input-container-email');
            const containerMobile = document.getElementById('input-container-mobile');
            const inputEmail = document.getElementById('email');
            const inputPhone = document.getElementById('phone');

            if (mode === 'email') {
                // Aktifkan Tab Email secara visual
                tabEmail.className = "flex-1 text-center font-semibold text-gray-900 text-base pb-3 border-b-2 border-[#3fb6ff] transition-all";
                tabMobile.className = "flex-1 text-center font-medium text-gray-400 text-base pb-3 border-b-2 border-transparent hover:text-gray-600 transition-all";
                
                // Tukar tampilan input
                containerEmail.classList.remove('hidden');
                containerMobile.classList.add('hidden');
                
                // Amankan atribut formulir agar data pengiriman tidak bentrok
                inputEmail.disabled = false; inputEmail.required = true;
                inputPhone.disabled = true; inputPhone.required = false;
            } else {
                // Aktifkan Tab Mobile Number secara visual
                tabMobile.className = "flex-1 text-center font-semibold text-gray-900 text-base pb-3 border-b-2 border-[#3fb6ff] transition-all";
                tabEmail.className = "flex-1 text-center font-medium text-gray-400 text-base pb-3 border-b-2 border-transparent hover:text-gray-600 transition-all";
                
                // Tukar tampilan input
                containerMobile.classList.remove('hidden');
                containerEmail.classList.add('hidden');
                
                // Amankan atribut formulir agar data pengiriman tidak bentrok
                inputPhone.disabled = false; inputPhone.required = true;
                inputEmail.disabled = true; inputEmail.required = false;
            }
        }
    </script>
</body>
</html><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/auth/login.blade.php ENDPATH**/ ?>