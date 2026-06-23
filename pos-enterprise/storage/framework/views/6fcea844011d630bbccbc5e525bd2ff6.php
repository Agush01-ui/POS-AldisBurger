<div class="bg-white rounded-2xl shadow-sm px-6 py-4 flex flex-wrap items-center justify-between gap-4 border border-blue-100/60">
    
    <!-- ===== LEFT SIDE ===== -->
    <div class="flex items-center gap-4">
        <!-- Logo Icon -->
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-400 to-blue-500 flex items-center justify-center shadow-sm shadow-blue-200/50">
            <span class="text-white text-lg">🍔</span>
        </div>
        
        <div>
            <h1 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <span class="text-blue-500">POS</span>
                <span class="text-slate-700">Dashboard</span>
            </h1>
            <p class="text-sm text-slate-500 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full inline-block"></span>
                <span>Halo,</span>
                <span class="font-medium text-slate-700"><?php echo e(Auth::user()->name); ?></span>
            </p>
        </div>
    </div>

    <!-- ===== RIGHT SIDE ===== -->
    <div class="flex items-center gap-3 flex-wrap">
        
        <!-- ===== KASIR BERTUGAS ===== -->
        <div class="flex items-center gap-3 bg-blue-50 rounded-xl px-4 py-2 border border-blue-100">
            <div class="relative">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-blue-500 flex items-center justify-center text-white font-semibold text-sm shadow-sm shadow-blue-200/50">
                    <?php echo e(strtoupper(substr($kasirName ?? Auth::user()->name, 0, 1))); ?>

                </div>
                <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-400 border-2 border-white rounded-full"></span>
            </div>
            <div>
                <p class="text-[10px] text-blue-400 font-medium uppercase tracking-wider">Kasir Bertugas</p>
                <p class="text-sm font-semibold text-slate-700 leading-tight">
                    <?php echo e($kasirName ?? Auth::user()->name); ?>

                </p>
            </div>
        </div>

        <!-- ===== DATE ===== -->
        <div class="bg-blue-50 rounded-xl px-4 py-2 border border-blue-100 min-w-[110px]">
            <p class="font-medium text-slate-700 text-sm flex items-center gap-1.5">
                <i class="fa-regular fa-calendar text-blue-400 text-xs"></i>
                <?php echo e(now()->format('d M Y')); ?>

            </p>
            <p class="text-xs text-slate-400 flex items-center gap-1">
                <i class="fa-regular fa-clock text-slate-400 text-[10px]"></i>
                <?php echo e(now()->format('l')); ?>

            </p>
        </div>

        <!-- ===== NOTIFICATION ===== -->
        <div class="relative">
            <button id="notifBtn" class="relative w-9 h-9 rounded-xl bg-blue-50 hover:bg-blue-100 transition-all duration-300 flex items-center justify-center border border-blue-100 group">
                <i class="fa-regular fa-bell text-slate-500 text-lg group-hover:text-blue-500 transition-colors"></i>
                <span class="absolute -top-0.5 -right-0.5 bg-rose-400 text-white rounded-full text-[9px] font-medium px-1.5 py-0.5 min-w-[17px] text-center shadow-sm shadow-rose-200/50">
                    3
                </span>
            </button>
            
            <!-- Notification Dropdown -->
            <div id="notifDropdown" class="absolute right-0 mt-2 w-72 bg-white rounded-xl shadow-lg border border-blue-100 hidden z-50 overflow-hidden">
                <div class="p-3 border-b border-blue-100">
                    <h4 class="font-semibold text-slate-700 text-sm">Notifikasi</h4>
                </div>
                <div class="p-2 space-y-1 max-h-56 overflow-y-auto">
                    <div class="flex items-start gap-3 p-2 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 text-sm shrink-0">📦</div>
                        <div>
                            <p class="text-sm font-medium text-slate-700">Pesanan baru masuk</p>
                            <p class="text-xs text-slate-400">2 menit yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-2 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500 text-sm shrink-0">✅</div>
                        <div>
                            <p class="text-sm font-medium text-slate-700">Pesanan selesai</p>
                            <p class="text-xs text-slate-400">15 menit yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-2 hover:bg-blue-50 rounded-lg transition-colors cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-500 text-sm shrink-0">⚠️</div>
                        <div>
                            <p class="text-sm font-medium text-slate-700">Stok produk menipis</p>
                            <p class="text-xs text-slate-400">1 jam yang lalu</p>
                        </div>
                    </div>
                </div>
                <div class="p-3 border-t border-blue-100 text-center">
                    <a href="#" class="text-xs text-blue-500 font-medium hover:text-blue-600 transition-colors">Lihat semua</a>
                </div>
            </div>
        </div>

        <!-- ===== USER PROFILE ===== -->
        <div class="flex items-center gap-2.5 pl-3 border-l border-blue-100">
            <div class="relative cursor-pointer" onclick="toggleUserMenu()">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-blue-500 flex items-center justify-center text-white font-semibold text-sm shadow-sm shadow-blue-200/50">
                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                </div>
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-400 border-2 border-white rounded-full"></span>
            </div>

            <div class="hidden sm:block">
                <h3 class="font-medium text-slate-700 text-sm leading-tight">
                    <?php echo e(Auth::user()->name); ?>

                </h3>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">
                        <?php echo e(ucfirst(Auth::user()->role ?? 'Kasir')); ?>

                    </span>
                </div>
            </div>

            <button onclick="toggleUserMenu()" class="text-slate-300 hover:text-slate-500 transition-colors text-xs">
                <i class="fa-solid fa-chevron-down"></i>
            </button>
        </div>

    </div>
</div>

<!-- ===== USER DROPDOWN ===== -->
<div id="userMenu" class="absolute right-8 mt-1 w-52 bg-white rounded-xl shadow-lg border border-blue-100 hidden z-50 overflow-hidden" style="top: 80px;">
    <div class="p-3.5 border-b border-blue-100">
        <p class="font-semibold text-slate-700 text-sm"><?php echo e(Auth::user()->name); ?></p>
        <p class="text-xs text-slate-400 mt-0.5"><?php echo e(Auth::user()->email); ?></p>
        <div class="mt-2 flex items-center gap-2">
            <span class="text-[10px] text-emerald-500 bg-emerald-50 px-2 py-0.5 rounded-full">● Online</span>
        </div>
    </div>
    <div class="p-1.5 space-y-0.5">
        <a href="#" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-600 hover:bg-blue-50 rounded-lg transition-colors">
            <i class="fa-regular fa-user text-blue-400 w-4 text-sm"></i>
            Profile
        </a>
        <a href="#" class="flex items-center gap-3 px-3 py-2 text-sm text-slate-600 hover:bg-blue-50 rounded-lg transition-colors">
            <i class="fa-regular fa-gear text-blue-400 w-4 text-sm"></i>
            Pengaturan
        </a>
        <hr class="my-1 border-blue-100">
        <form action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="flex items-center gap-3 px-3 py-2 text-sm text-rose-500 hover:bg-rose-50 rounded-lg transition-colors w-full">
                <i class="fa-solid fa-right-from-bracket text-rose-400 w-4 text-sm"></i>
                Logout
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ===== NOTIFICATION TOGGLE =====
    const notifBtn = document.getElementById('notifBtn');
    const notifDropdown = document.getElementById('notifDropdown');

    if (notifBtn && notifDropdown) {
        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notifDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });
    }

    // ===== USER MENU TOGGLE =====
    window.toggleUserMenu = function() {
        const menu = document.getElementById('userMenu');
        menu.classList.toggle('hidden');
    };

    document.addEventListener('click', function(e) {
        const menu = document.getElementById('userMenu');
        const userSection = document.querySelector('.flex.items-center.gap-2\\.5.pl-3');
        if (userSection && !userSection.contains(e.target) && menu) {
            menu.classList.add('hidden');
        }
    });

    console.log('✨ Dashboard header loaded!');
});
</script>

<style>
    /* ===== ANIMATIONS ===== */
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
    }
    
    .w-1\.5 {
        animation: pulse-dot 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    /* ===== DROPDOWN ===== */
    #notifDropdown, #userMenu {
        transform-origin: top right;
        transition: all 0.2s ease;
    }
    
    #notifDropdown:not(.hidden), #userMenu:not(.hidden) {
        opacity: 1;
        transform: scale(1);
    }
    
    #notifDropdown.hidden, #userMenu.hidden {
        opacity: 0;
        transform: scale(0.95);
        pointer-events: none;
    }

    /* ===== SCROLLBAR ===== */
    #notifDropdown .max-h-56::-webkit-scrollbar {
        width: 3px;
    }
    #notifDropdown .max-h-56::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    #notifDropdown .max-h-56::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 10px;
    }

    /* ===== DARK MODE ===== */
    @media (prefers-color-scheme: dark) {
        .bg-white { background: #1a1a2e; }
        .text-slate-800 { color: #e8ecf0; }
        .text-slate-700 { color: #d0d7de; }
        .text-slate-600 { color: #b0b7c4; }
        .text-slate-500, .text-slate-400 { color: #6B8BA4; }
        .border-blue-100 { border-color: #2a3a5e; }
        .bg-blue-50 { background: #1a2a4e; }
        .bg-slate-100 { background: #3a3a5e; }
        #notifDropdown, #userMenu { background: #1a1a2e; border-color: #2a3a5e; }
        #notifDropdown .border-blue-100, #userMenu .border-blue-100 { border-color: #2a3a5e; }
        .shadow-sm { box-shadow: 0 2px 12px rgba(0,0,0,0.3); }
        .shadow-lg { box-shadow: 0 8px 40px rgba(0,0,0,0.4); }
        #notifDropdown .hover\:bg-blue-50:hover { background: #1a2a4e; }
        #userMenu .hover\:bg-blue-50:hover { background: #1a2a4e; }
        #userMenu .hover\:bg-rose-50:hover { background: #2a1a2e; }
        .border-l { border-color: #2a3a5e; }
    }
</style><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>