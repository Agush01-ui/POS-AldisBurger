<!-- ===== SIDEBAR NAVIGASI ===== -->
<style>
    /* ===== SIDEBAR VARIABLES ===== */
    :root {
        --primary: #4A90D9;
        --primary-light: #6BA8E8;
        --primary-lighter: #D6E8F8;
        --primary-lightest: #EBF3FB;
        --primary-dark: #3A7BC8;
        --primary-gradient: linear-gradient(135deg, #4A90D9 0%, #6BA8E8 50%, #8BBEEF 100%);
        --success: #5CB87A;
        --warning: #F4C542;
        --danger: #E87474;
        --text-primary: #2C3E50;
        --text-secondary: #6B8BA4;
        --text-muted: #9AB0C4;
        --bg-sidebar: #FFFFFF;
        --border-light: #E8F0F8;
        --shadow-sidebar: 0 4px 30px rgba(74, 144, 217, 0.08);
        --radius-lg: 20px;
        --radius-md: 14px;
        --radius-sm: 10px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --bg-body: #F4F9FF;
    }

    /* ===== DARK MODE VARIABLES ===== */
    [data-theme="dark"] {
        --primary: #6BA8E8;
        --primary-light: #8BBEEF;
        --primary-lighter: #4A6A8A;
        --primary-lightest: #1A2A4A;
        --primary-dark: #4A90D9;
        --text-primary: #E8ECF0;
        --text-secondary: #B0C4D8;
        --text-muted: #6B8BA4;
        --bg-sidebar: #1A1A2E;
        --border-light: #2A3A5E;
        --shadow-sidebar: 0 4px 30px rgba(0, 0, 0, 0.4);
        --bg-body: #0F0F1A;
    }

    /* ===== BODY DARK MODE ===== */
    body {
        background: var(--bg-body);
        transition: var(--transition);
    }

    /* ===== SIDEBAR CONTAINER ===== */
    .sidebar-pos {
        width: 280px;
        min-width: 280px;
        background: var(--bg-sidebar);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sidebar);
        border: 1px solid var(--border-light);
        padding: 24px 20px;
        display: flex;
        flex-direction: column;
        height: calc(100vh - 80px);
        position: sticky;
        top: 20px;
        transition: var(--transition);
        overflow-y: auto;
    }
    .sidebar-pos::-webkit-scrollbar { width: 3px; }
    .sidebar-pos::-webkit-scrollbar-track { background: var(--border-light); border-radius: 10px; }
    .sidebar-pos::-webkit-scrollbar-thumb { background: var(--primary-lighter); border-radius: 10px; }

    /* ===== BRAND SECTION ===== */
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 28px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--border-light);
        transition: var(--transition);
    }
    .sidebar-brand .brand-icon {
        width: 52px;
        height: 52px;
        border-radius: var(--radius-md);
        background: var(--primary-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        font-weight: 700;
        color: white;
        box-shadow: 0 4px 16px rgba(74, 144, 217, 0.25);
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
    }
    .sidebar-brand .brand-icon::after {
        content: '';
        position: absolute;
        top: -30%;
        right: -30%;
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    .sidebar-brand .brand-text h1 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        line-height: 1.2;
        letter-spacing: -0.3px;
        transition: var(--transition);
    }
    .sidebar-brand .brand-text h1 span {
        color: var(--primary);
    }
    .sidebar-brand .brand-text p {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin: 0;
        font-weight: 500;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        transition: var(--transition);
    }

    /* ===== NAVIGATION ===== */
    .sidebar-nav {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .sidebar-nav .nav-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 8px 12px 6px;
        margin-top: 4px;
        transition: var(--transition);
    }
    .sidebar-nav .nav-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        border-radius: var(--radius-sm);
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        transition: var(--transition);
        cursor: pointer;
        position: relative;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
    }
    .sidebar-nav .nav-item:hover {
        background: var(--primary-lightest);
        color: var(--primary);
        transform: translateX(4px);
    }
    .sidebar-nav .nav-item:hover .nav-icon {
        transform: scale(1.1);
    }
    .sidebar-nav .nav-item.active {
        background: var(--primary-lightest);
        color: var(--primary);
        font-weight: 600;
        box-shadow: inset 4px 0 0 var(--primary);
    }
    .sidebar-nav .nav-item.active .nav-icon {
        color: var(--primary);
    }
    .sidebar-nav .nav-item .nav-icon {
        width: 32px;
        height: 32px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        transition: var(--transition);
        flex-shrink: 0;
        background: var(--primary-lightest);
        color: var(--primary);
    }
    .sidebar-nav .nav-item .nav-icon.dashboard { background: var(--primary-lightest); color: var(--primary); }
    .sidebar-nav .nav-item .nav-icon.terminal { background: var(--primary-lightest); color: var(--primary); }
    .sidebar-nav .nav-item .nav-icon.orders { background: var(--primary-lightest); color: var(--primary); }
    .sidebar-nav .nav-item .nav-icon.transactions { background: #FEF7E6; color: #F4C542; }
    .sidebar-nav .nav-item .nav-icon.reports { background: #E6F7ED; color: #5CB87A; }
    .sidebar-nav .nav-item .nav-icon.settings { background: #F0ECF9; color: #7C6FC7; }

    /* Dark mode icon backgrounds */
    [data-theme="dark"] .sidebar-nav .nav-item .nav-icon.dashboard { background: #1A2A4A; }
    [data-theme="dark"] .sidebar-nav .nav-item .nav-icon.terminal { background: #1A2A4A; }
    [data-theme="dark"] .sidebar-nav .nav-item .nav-icon.orders { background: #1A2A4A; }
    [data-theme="dark"] .sidebar-nav .nav-item .nav-icon.transactions { background: #2A2A1A; color: #F4C542; }
    [data-theme="dark"] .sidebar-nav .nav-item .nav-icon.reports { background: #1A2A1A; color: #5CB87A; }
    [data-theme="dark"] .sidebar-nav .nav-item .nav-icon.settings { background: #2A1A2A; color: #7C6FC7; }

    .sidebar-nav .nav-item .nav-badge {
        margin-left: auto;
        background: var(--danger);
        color: white;
        font-size: 0.6rem;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 20px;
        animation: pulse-badge 2s infinite;
    }
    .sidebar-nav .nav-item .nav-badge.success {
        background: var(--success);
    }
    .sidebar-nav .nav-item .nav-badge.warning {
        background: var(--warning);
    }
    @keyframes pulse-badge {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .sidebar-nav .nav-item .nav-arrow {
        margin-left: auto;
        font-size: 0.7rem;
        color: var(--text-muted);
        transition: var(--transition);
    }
    .sidebar-nav .nav-item:hover .nav-arrow {
        color: var(--primary);
        transform: translateX(3px);
    }

    /* ===== DIVIDER ===== */
    .sidebar-divider {
        height: 1px;
        background: var(--border-light);
        margin: 12px 12px;
        transition: var(--transition);
    }

    /* ===== DARK MODE TOGGLE ===== */
    .theme-toggle-wrapper {
        padding: 8px 12px;
        margin-top: 8px;
        border-top: 2px solid var(--border-light);
        padding-top: 16px;
        transition: var(--transition);
    }
    .theme-toggle-wrapper .toggle-label {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 8px;
        display: block;
    }
    .theme-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--border-light);
        border-radius: 30px;
        padding: 4px;
        cursor: pointer;
        transition: var(--transition);
        position: relative;
        min-height: 40px;
    }
    .theme-toggle:hover {
        opacity: 0.9;
        transform: scale(1.02);
    }
    .theme-toggle .toggle-option {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 25px;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-secondary);
        transition: var(--transition);
        position: relative;
        z-index: 1;
        border: none;
        background: none;
        cursor: pointer;
    }
    .theme-toggle .toggle-option.active {
        background: var(--bg-sidebar);
        color: var(--primary);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .theme-toggle .toggle-option .icon {
        font-size: 0.9rem;
    }
    .theme-toggle .toggle-slider {
        position: absolute;
        top: 4px;
        left: 4px;
        width: calc(50% - 4px);
        height: calc(100% - 8px);
        background: var(--bg-sidebar);
        border-radius: 25px;
        transition: var(--transition);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .theme-toggle .toggle-slider.dark {
        left: calc(50% + 0px);
    }

    /* ===== BOTTOM SECTION ===== */
    .sidebar-bottom {
        margin-top: auto;
        padding-top: 16px;
        border-top: 2px solid var(--border-light);
        transition: var(--transition);
    }
    .sidebar-bottom .user-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: var(--radius-sm);
        transition: var(--transition);
        cursor: pointer;
    }
    .sidebar-bottom .user-profile:hover {
        background: var(--primary-lightest);
    }
    .sidebar-bottom .user-profile .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--primary-gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1rem;
        flex-shrink: 0;
        transition: var(--transition);
    }
    .sidebar-bottom .user-profile .user-info {
        flex: 1;
    }
    .sidebar-bottom .user-profile .user-info .name {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
        transition: var(--transition);
    }
    .sidebar-bottom .user-profile .user-info .role {
        font-size: 0.7rem;
        color: var(--text-muted);
        transition: var(--transition);
    }
    .sidebar-bottom .user-profile .logout-btn {
        color: var(--text-muted);
        transition: var(--transition);
        background: none;
        border: none;
        font-size: 1rem;
        cursor: pointer;
        padding: 4px;
    }
    .sidebar-bottom .user-profile .logout-btn:hover {
        color: var(--danger);
        transform: scale(1.1);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .sidebar-pos {
            width: 240px;
            min-width: 240px;
            padding: 20px 16px;
        }
        .sidebar-brand .brand-text h1 { font-size: 1rem; }
        .sidebar-nav .nav-item { padding: 10px 14px; font-size: 0.85rem; gap: 12px; }
        .sidebar-nav .nav-item .nav-icon { width: 28px; height: 28px; font-size: 0.95rem; }
    }
    @media (max-width: 768px) {
        .sidebar-pos {
            width: 100%;
            min-width: 0;
            height: auto;
            position: relative;
            top: 0;
            border-radius: var(--radius-md);
            padding: 16px;
        }
        .sidebar-brand { margin-bottom: 16px; padding-bottom: 14px; }
        .sidebar-brand .brand-icon { width: 44px; height: 44px; font-size: 1.3rem; }
        .sidebar-brand .brand-text h1 { font-size: 1.1rem; }
        .sidebar-nav { flex-direction: row; flex-wrap: wrap; gap: 4px; }
        .sidebar-nav .nav-label { display: none; }
        .sidebar-nav .nav-item { 
            flex: 1; 
            min-width: calc(50% - 4px);
            padding: 10px 12px;
            justify-content: center;
            border-radius: var(--radius-sm);
        }
        .sidebar-nav .nav-item .nav-text { display: none; }
        .sidebar-nav .nav-item .nav-icon { width: 32px; height: 32px; font-size: 1rem; }
        .sidebar-nav .nav-item .nav-badge { display: none; }
        .sidebar-divider { display: none; }
        .sidebar-bottom { display: none; }
        .theme-toggle-wrapper { display: none; }
    }
    @media (max-width: 480px) {
        .sidebar-nav .nav-item { min-width: calc(33.33% - 4px); }
        .sidebar-nav .nav-item .nav-icon { width: 28px; height: 28px; font-size: 0.85rem; }
    }
</style>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar-pos">
    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-icon">A</div>
        <div class="brand-text">
            <h1>POS <span>Kasir</span></h1>
            <p>Aldis Burger</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>

        <!-- Dashboard -->
        <a href="<?php echo e(route('cashier.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('cashier.dashboard') ? 'active' : ''); ?>">
            <span class="nav-icon dashboard">📊</span>
            <span class="nav-text">Dashboard</span>
        </a>

        <!-- POS Terminal -->
        <a href="<?php echo e(route('pos.terminal')); ?>" class="nav-item <?php echo e(request()->routeIs('pos.terminal') ? 'active' : ''); ?>">
            <span class="nav-icon terminal">🛒</span>
            <span class="nav-text">POS Terminal</span>
            <span class="nav-badge success">Online</span>
        </a>

        <!-- Order Aktif -->
        <a href="<?php echo e(route('cashier.orders')); ?>" class="nav-item <?php echo e(request()->routeIs('cashier.orders') ? 'active' : ''); ?>">
            <span class="nav-icon orders">📋</span>
            <span class="nav-text">Order Aktif</span>
            <?php if(isset($activeOrdersCount) && $activeOrdersCount > 0): ?>
            <span class="nav-badge"><?php echo e($activeOrdersCount); ?></span>
            <?php endif; ?>
        </a>

        <!-- Riwayat Transaksi -->
        <a href="<?php echo e(route('cashier.transactions')); ?>" class="nav-item <?php echo e(request()->routeIs('cashier.transactions') ? 'active' : ''); ?>">
            <span class="nav-icon transactions">💳</span>
            <span class="nav-text">Riwayat Transaksi</span>
        </a>

        <!-- ===== DIVIDER ===== -->
        <div class="sidebar-divider"></div>

        <!-- ===== DARK MODE TOGGLE ===== -->
        <div class="theme-toggle-wrapper">
            <span class="toggle-label">🌓 Tampilan</span>
            <div class="theme-toggle" id="themeToggle">
                <div class="toggle-slider" id="toggleSlider"></div>
                <button class="toggle-option active" data-theme="light" id="lightTheme">
                    <span class="icon">☀️</span>
                    <span class="text">Terang</span>
                </button>
                <button class="toggle-option" data-theme="dark" id="darkTheme">
                    <span class="icon">🌙</span>
                    <span class="text">Gelap</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Bottom Section -->
    <div class="sidebar-bottom">
        <div class="user-profile">
            <div class="avatar">A</div>
            <div class="user-info">
                <div class="name">Admin Kasir</div>
                <div class="role">Aldis Burger</div>
            </div>
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="logout-btn" title="Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- ===== FONT AWESOME (jika belum ada) ===== -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

<!-- ===== DARK MODE SCRIPT ===== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ===== DARK MODE TOGGLE =====
    const themeToggle = document.getElementById('themeToggle');
    const lightBtn = document.getElementById('lightTheme');
    const darkBtn = document.getElementById('darkTheme');
    const slider = document.getElementById('toggleSlider');

    // Get saved theme or system preference
    const savedTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const defaultTheme = savedTheme || (systemPrefersDark ? 'dark' : 'light');

    // Apply theme
    function setTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.body.setAttribute('data-theme', 'dark');
            lightBtn.classList.remove('active');
            darkBtn.classList.add('active');
            slider.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
            document.body.removeAttribute('data-theme');
            darkBtn.classList.remove('active');
            lightBtn.classList.add('active');
            slider.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }

    // Initial theme
    setTheme(defaultTheme);

    // Toggle handlers
    lightBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        setTheme('light');
    });

    darkBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        setTheme('dark');
    });

    // Click on toggle container
    themeToggle.addEventListener('click', function(e) {
        // If click is directly on the toggle or slider
        if (e.target === themeToggle || e.target === slider) {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
        }
    });

    // ===== KEYBOARD SHORTCUT: Ctrl+Shift+D untuk toggle dark mode =====
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.shiftKey && (e.key === 'd' || e.key === 'D')) {
            e.preventDefault();
            const currentTheme = document.documentElement.getAttribute('data-theme');
            setTheme(currentTheme === 'dark' ? 'light' : 'dark');
            showToast(currentTheme === 'dark' ? '☀️ Mode Terang' : '🌙 Mode Gelap');
        }
    });

    // ===== SIMPLE TOAST NOTIFICATION =====
    function showToast(message) {
        const existing = document.querySelector('.theme-toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'theme-toast';
        toast.innerHTML = message;
        Object.assign(toast.style, {
            position: 'fixed',
            bottom: '30px',
            left: '50%',
            transform: 'translateX(-50%)',
            background: '#2C3E50',
            color: 'white',
            padding: '12px 24px',
            borderRadius: '12px',
            fontSize: '14px',
            fontWeight: '600',
            boxShadow: '0 8px 40px rgba(0,0,0,0.3)',
            zIndex: '9999',
            opacity: '0',
            transition: 'all 0.4s ease',
            fontFamily: "'Segoe UI', Arial, sans-serif",
            letterSpacing: '0.5px'
        });

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(-50%) translateY(0)';
        }, 50);

        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(-50%) translateY(20px)';
            setTimeout(() => toast.remove(), 400);
        }, 2000);
    }

    // ===== SIDEBAR ACTIVE STATE =====
    const navItems = document.querySelectorAll('.sidebar-nav .nav-item');
    navItems.forEach(item => {
        item.addEventListener('click', function() {
            navItems.forEach(i => i.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // ===== LOGOUT CONFIRMATION =====
    const logoutBtn = document.querySelector('.logout-btn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if (!confirm('Yakin ingin logout?')) {
                e.preventDefault();
            }
        });
    }

    console.log('✨ Sidebar with dark mode loaded!');
    console.log('💡 Shortcut: Ctrl+Shift+D to toggle dark mode');
});
</script>

<!-- ===== TOAST STYLES ===== -->
<style>
    .theme-toast {
        font-family: 'Segoe UI', Arial, sans-serif;
    }
    @media (prefers-color-scheme: dark) {
        .theme-toast {
            background: #3A4A6A !important;
        }
    }
</style><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/layouts/cashier-sidebar.blade.php ENDPATH**/ ?>