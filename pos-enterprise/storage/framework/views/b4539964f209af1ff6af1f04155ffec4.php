<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aldis Burger</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    <style>
        :root {
            --primary: #F59E0B;
            --primary-light: #FBBF24;
            --primary-lighter: #FCD34D;
            --primary-lightest: #FEF3C7;
            --primary-dark: #D97706;
            --secondary: #EF4444;
            --dark: #111827;
            --dark-secondary: #1F2937;
            --bg-main: #FEFCF8;
            --text-primary: #1F2937;
            --text-secondary: #6B7280;
            --text-muted: #9CA3AF;
            --white: #FFFFFF;
            --shadow-sm: 0 2px 8px rgba(245, 158, 11, 0.08);
            --shadow-md: 0 4px 20px rgba(245, 158, 11, 0.12);
            --shadow-lg: 0 8px 40px rgba(245, 158, 11, 0.18);
            --radius-sm: 10px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            background: var(--bg-main);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: var(--dark);
            border-bottom: 2px solid rgba(245, 158, 11, 0.15);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: var(--transition);
        }
        .navbar.scrolled {
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.3);
        }
        .navbar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .navbar .brand .logo-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.25);
        }
        .navbar .brand h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
            letter-spacing: -0.5px;
        }
        .navbar .brand h1 span {
            color: var(--primary);
        }
        .navbar .brand p {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.4);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: -2px;
        }

        /* ===== NAV LINKS ===== */
        .nav-link {
            color: rgba(255,255,255,0.7);
            transition: var(--transition);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 8px 18px;
            border-radius: var(--radius-sm);
            text-decoration: none;
        }
        .nav-link:hover {
            color: var(--primary);
            background: rgba(245, 158, 11, 0.08);
        }
        .nav-link.active {
            color: var(--primary);
            background: rgba(245, 158, 11, 0.12);
        }

        /* ===== CART BUTTON WITH DROPDOWN ===== */
        .cart-wrapper {
            position: relative;
        }
        .cart-btn {
            position: relative;
            width: 44px;
            height: 44px;
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255,255,255,0.7);
            transition: var(--transition);
            text-decoration: none;
            cursor: pointer;
        }
        .cart-btn:hover {
            background: rgba(245, 158, 11, 0.1);
            border-color: var(--primary);
            color: var(--primary);
        }
        .cart-btn .badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--secondary);
            color: white;
            font-size: 0.6rem;
            font-weight: 700;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse-badge 2s infinite;
        }
        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* ===== CART DROPDOWN ===== */
        .cart-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 380px;
            max-height: 500px;
            background: var(--dark);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--radius-lg);
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: var(--transition);
            overflow: hidden;
            z-index: 1001;
        }
        .cart-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .cart-dropdown .dropdown-header {
            padding: 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cart-dropdown .dropdown-header h3 {
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }
        .cart-dropdown .dropdown-header .item-count {
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
        }
        .cart-dropdown .dropdown-body {
            max-height: 320px;
            overflow-y: auto;
            padding: 8px 0;
        }
        .cart-dropdown .dropdown-body::-webkit-scrollbar {
            width: 4px;
        }
        .cart-dropdown .dropdown-body::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }
        .cart-dropdown .dropdown-body::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 10px;
        }
        .cart-dropdown .cart-item-dropdown {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            transition: var(--transition);
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }
        .cart-dropdown .cart-item-dropdown:hover {
            background: rgba(245, 158, 11, 0.05);
        }
        .cart-dropdown .cart-item-dropdown .item-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius-sm);
            background: rgba(245, 158, 11, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .cart-dropdown .cart-item-dropdown .item-info {
            flex: 1;
        }
        .cart-dropdown .cart-item-dropdown .item-info .name {
            color: white;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .cart-dropdown .cart-item-dropdown .item-info .meta {
            color: rgba(255,255,255,0.4);
            font-size: 0.75rem;
        }
        .cart-dropdown .cart-item-dropdown .item-total {
            color: var(--primary);
            font-weight: 700;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        .cart-dropdown .empty-cart {
            padding: 40px 20px;
            text-align: center;
            color: rgba(255,255,255,0.4);
        }
        .cart-dropdown .empty-cart .emoji {
            font-size: 2.5rem;
            display: block;
            margin-bottom: 8px;
        }
        .cart-dropdown .empty-cart p {
            font-size: 0.9rem;
        }
        .cart-dropdown .dropdown-footer {
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
            display: flex;
            gap: 10px;
        }
        .cart-dropdown .dropdown-footer .btn-cart {
            flex: 1;
            padding: 10px;
            border-radius: var(--radius-sm);
            text-align: center;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: var(--transition);
        }
        .cart-dropdown .dropdown-footer .btn-cart-primary {
            background: var(--primary);
            color: var(--dark);
        }
        .cart-dropdown .dropdown-footer .btn-cart-primary:hover {
            background: var(--primary-dark);
            color: white;
        }
        .cart-dropdown .dropdown-footer .btn-cart-outline {
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.7);
        }
        .cart-dropdown .dropdown-footer .btn-cart-outline:hover {
            background: rgba(255,255,255,0.1);
        }

        /* ===== PROFILE BUTTON ===== */
        .profile-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 14px 4px 4px;
            border-radius: 50px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            transition: var(--transition);
            cursor: pointer;
        }
        .profile-btn:hover {
            background: rgba(245, 158, 11, 0.1);
            border-color: var(--primary);
        }
        .profile-btn .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-weight: 700;
            font-size: 0.85rem;
            overflow: hidden;
            flex-shrink: 0;
        }
        .profile-btn .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-btn .info .name {
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
        }
        .profile-btn .info .role {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.4);
            text-transform: capitalize;
        }
        .profile-btn .chevron {
            color: rgba(255,255,255,0.3);
            font-size: 0.7rem;
            transition: var(--transition);
        }

        /* ===== PROFILE DROPDOWN ===== */
        .profile-dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 320px;
            background: var(--dark);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--radius-lg);
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: var(--transition);
            overflow: hidden;
            z-index: 1001;
        }
        .profile-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        .profile-dropdown .user-info {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .profile-dropdown .user-info .avatar-lg {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-weight: 700;
            font-size: 1.3rem;
            overflow: hidden;
            flex-shrink: 0;
        }
        .profile-dropdown .user-info .avatar-lg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-dropdown .user-info .details .name {
            font-size: 1rem;
            font-weight: 700;
            color: white;
        }
        .profile-dropdown .user-info .details .email {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.4);
        }
        .profile-dropdown .dropdown-footer {
            padding: 12px 16px 16px;
            border-top: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .profile-dropdown .dropdown-footer .btn-edit {
            padding: 10px;
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.8);
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
            font-size: 0.85rem;
            text-align: center;
            text-decoration: none;
            display: block;
        }
        .profile-dropdown .dropdown-footer .btn-edit:hover {
            background: rgba(245, 158, 11, 0.1);
            color: var(--primary);
        }
        .profile-dropdown .dropdown-footer .btn-logout {
            padding: 10px;
            border-radius: var(--radius-sm);
            background: rgba(239, 68, 68, 0.1);
            color: #EF4444;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.85rem;
            width: 100%;
        }
        .profile-dropdown .dropdown-footer .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        /* ===== MOBILE MENU ===== */
        .mobile-menu {
            display: none;
            background: var(--dark);
            padding: 16px 20px 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }
        .mobile-menu.open {
            display: block;
        }
        .mobile-menu .nav-link {
            display: block;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
        }
        .mobile-menu .nav-link:last-child {
            border-bottom: none;
        }

        /* ===== TOAST ===== */
        .toast-custom {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            background: var(--dark);
            color: white;
            padding: 14px 24px;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease;
            border-left: 4px solid var(--primary);
        }
        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* ===== MODAL ===== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.show {
            display: flex;
        }
        .modal-box {
            background: var(--dark);
            border-radius: var(--radius-lg);
            padding: 32px;
            max-width: 420px;
            width: 100%;
            border: 1px solid rgba(255,255,255,0.06);
        }
        .modal-box h2 {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .modal-box p {
            color: rgba(255,255,255,0.5);
            margin-bottom: 24px;
        }
        .modal-box .modal-actions {
            display: flex;
            gap: 10px;
        }
        .modal-box .modal-actions .btn-cancel {
            flex: 1;
            padding: 12px;
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,0.05);
            color: rgba(255,255,255,0.7);
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }
        .modal-box .modal-actions .btn-cancel:hover {
            background: rgba(255,255,255,0.1);
        }
        .modal-box .modal-actions .btn-confirm {
            flex: 1;
            padding: 12px;
            border-radius: var(--radius-sm);
            background: #EF4444;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }
        .modal-box .modal-actions .btn-confirm:hover {
            background: #DC2626;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .nav-links { display: none; }
            .mobile-menu { display: none; }
            .mobile-menu.open { display: block; }
            .hamburger { display: block !important; }
            .cart-dropdown { width: 320px; right: -10px; }
        }
        @media (max-width: 768px) {
            .navbar .brand h1 { font-size: 1.2rem; }
            .navbar .brand .logo-icon { width: 40px; height: 40px; font-size: 1.3rem; }
            .profile-btn .info { display: none; }
            .profile-btn { padding: 4px; }
            .profile-dropdown { width: 280px; right: -10px; }
            .cart-dropdown { width: 300px; right: -10px; }
            .toast-custom { top: 80px; right: 12px; left: 12px; padding: 12px 16px; font-size: 0.9rem; }
        }
        @media (max-width: 480px) {
            .navbar .brand h1 { font-size: 1rem; }
            .navbar .brand p { font-size: 0.5rem; }
            .cart-btn { width: 38px; height: 38px; }
            .cart-btn .badge { width: 18px; height: 18px; font-size: 0.5rem; top: -3px; right: -3px; }
            .cart-dropdown { width: 280px; right: -5px; }
            .cart-dropdown .cart-item-dropdown { padding: 8px 14px; }
            .cart-dropdown .cart-item-dropdown .item-icon { width: 32px; height: 32px; font-size: 1rem; }
            .profile-btn .avatar { width: 30px; height: 30px; font-size: 0.7rem; }
            .profile-dropdown { width: 260px; right: -5px; }
            .modal-box { padding: 24px; }
        }
    </style>
</head>
<body>

<?php
$cartCount = 0;
$cartItems = [];
if(Auth::check()) {
    $cart = \App\Models\Cart::where('user_id', Auth::id())->first();
    if($cart){
        $cartCount = $cart->items->sum('qty');
        $cartItems = $cart->items()->with('product')->get();
    }
}
?>

<!-- ===== TOAST ===== -->
<?php if(session('success')): ?>
<div class="toast-custom" id="toast">
    <span class="emoji">✅</span>
    <span><?php echo e(session('success')); ?></span>
</div>
<script>
    setTimeout(() => {
        const toast = document.getElementById('toast');
        if(toast) toast.remove();
    }, 3000);
</script>
<?php endif; ?>

<!-- ===== NAVBAR ===== -->
<nav class="navbar" id="navbar">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-20">
            
            <!-- Brand -->
            <a href="<?php echo e(route('user.dashboard')); ?>" class="brand">
                <div class="logo-icon">🍔</div>
                <div>
                    <h1>ALDIS<span>BURGER</span></h1>
                    <p>Fresh & Fast Service</p>
                </div>
            </a>

            <!-- Nav Links -->
            <div class="nav-links hidden lg:flex items-center gap-1">
                <a href="<?php echo e(route('user.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('user.dashboard') ? 'active' : ''); ?>">
                    Home
                </a>
                <a href="<?php echo e(route('menu.index')); ?>" class="nav-link <?php echo e(request()->routeIs('menu.index') ? 'active' : ''); ?>">
                    Menu
                </a>
                <a href="<?php echo e(route('orders.index')); ?>" class="nav-link <?php echo e(request()->routeIs('orders.index') ? 'active' : ''); ?>">
                    Pesanan Saya
                </a>
                <a href="#tentang" class="nav-link">Tentang</a>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-3">
                
                <!-- Cart with Dropdown -->
                <div class="cart-wrapper">
                    <button id="cartBtn" class="cart-btn">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <?php if($cartCount > 0): ?>
                        <span class="badge"><?php echo e($cartCount); ?></span>
                        <?php endif; ?>
                    </button>

                    <!-- Cart Dropdown -->
                    <div id="cartDropdown" class="cart-dropdown">
                        <div class="dropdown-header">
                            <h3>🛒 Keranjang</h3>
                            <span class="item-count"><?php echo e($cartCount); ?> item</span>
                        </div>
                        <div class="dropdown-body">
                            <?php if($cartCount > 0 && $cartItems->count() > 0): ?>
                                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="cart-item-dropdown">
                                    <div class="item-icon">🍔</div>
                                    <div class="item-info">
                                        <div class="name"><?php echo e($item->product->nama_produk); ?></div>
                                        <div class="meta"><?php echo e($item->qty); ?> × Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></div>
                                    </div>
                                    <div class="item-total">Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="empty-cart">
                                    <span class="emoji">🛒</span>
                                    <p>Keranjang masih kosong</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="dropdown-footer">
                            <a href="<?php echo e(route('cart.index')); ?>" class="btn-cart btn-cart-primary">
                                <i class="fa-solid fa-eye"></i> Lihat Keranjang
                            </a>
                            <?php if($cartCount > 0): ?>
                            <a href="<?php echo e(route('checkout.index')); ?>" class="btn-cart btn-cart-outline">
                                Checkout →
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Profile -->
                <div class="relative">
                    <button id="profileBtn" class="profile-btn">
                        <span class="avatar">
                            <?php if(Auth::user()->avatar): ?>
                            <img src="<?php echo e(asset('storage/'.Auth::user()->avatar)); ?>" alt="Avatar">
                            <?php else: ?>
                            <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                            <?php endif; ?>
                        </span>
                        <div class="info">
                            <div class="name"><?php echo e(Auth::user()->name); ?></div>
                            <div class="role"><?php echo e(Auth::user()->role ?? 'Member'); ?></div>
                        </div>
                        <span class="chevron"><i class="fa-solid fa-chevron-down"></i></span>
                    </button>

                    <!-- Profile Dropdown -->
                    <div id="profileDropdown" class="profile-dropdown">
                        <div class="user-info">
                            <div class="avatar-lg">
                                <?php if(Auth::user()->avatar): ?>
                                <img src="<?php echo e(asset('storage/'.Auth::user()->avatar)); ?>" alt="Avatar">
                                <?php else: ?>
                                <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                                <?php endif; ?>
                            </div>
                            <div class="details">
                                <div class="name"><?php echo e(Auth::user()->name); ?></div>
                                <div class="email"><?php echo e(Auth::user()->email); ?></div>
                            </div>
                        </div>
                        <div class="dropdown-footer">
                            <a href="<?php echo e(route('profile.edit')); ?>" class="btn-edit">
                                ⚙️ Edit Profil
                            </a>
                            <button id="logoutBtn" class="btn-logout">
                                🚪 Logout
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Hamburger Mobile -->
                <button id="hamburgerBtn" class="hamburger hidden text-white text-2xl ml-1">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="mobile-menu">
        <a href="<?php echo e(route('user.dashboard')); ?>" class="nav-link">Home</a>
        <a href="<?php echo e(route('menu.index')); ?>" class="nav-link">Menu</a>
        <a href="<?php echo e(route('orders.index')); ?>" class="nav-link">Pesanan Saya</a>
        <a href="#tentang" class="nav-link">Tentang</a>
    </div>
</nav>

<!-- ===== MAIN CONTENT ===== -->
<main style="padding-top: 80px;">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- ===== LOGOUT MODAL ===== -->
<div id="logoutModal" class="modal-overlay">
    <div class="modal-box">
        <h2>🚪 Logout</h2>
        <p>Apakah Anda yakin ingin keluar dari akun ini?</p>
        <div class="modal-actions">
            <button id="cancelLogout" class="btn-cancel">Batal</button>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="flex:1;">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-confirm">Ya, Logout</button>
            </form>
        </div>
    </div>
</div>

<!-- ===== SCRIPT ===== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ===== NAVBAR SCROLL =====
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // ===== CART DROPDOWN =====
    const cartBtn = document.getElementById('cartBtn');
    const cartDropdown = document.getElementById('cartDropdown');

    if (cartBtn && cartDropdown) {
        cartBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            cartDropdown.classList.toggle('show');
            
            // Close profile dropdown if open
            if (profileDropdown) {
                profileDropdown.classList.remove('show');
            }
        });

        // Close cart dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const cartWrapper = document.querySelector('.cart-wrapper');
            if (cartWrapper && !cartWrapper.contains(e.target)) {
                cartDropdown.classList.remove('show');
            }
        });
    }

    // ===== PROFILE DROPDOWN =====
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
            
            // Close cart dropdown if open
            if (cartDropdown) {
                cartDropdown.classList.remove('show');
            }
        });

        document.addEventListener('click', function(e) {
            const profileWrapper = document.querySelector('.relative');
            if (profileWrapper && !profileWrapper.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });
    }

    // ===== MOBILE MENU =====
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (hamburgerBtn && mobileMenu) {
        hamburgerBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('open');
            this.querySelector('i').classList.toggle('fa-bars');
            this.querySelector('i').classList.toggle('fa-xmark');
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('open');
                hamburgerBtn.querySelector('i').classList.remove('fa-xmark');
                hamburgerBtn.querySelector('i').classList.add('fa-bars');
            });
        });
    }

    // ===== LOGOUT MODAL =====
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');

    if (logoutBtn && logoutModal) {
        logoutBtn.addEventListener('click', function() {
            logoutModal.classList.add('show');
        });
    }

    if (cancelLogout && logoutModal) {
        cancelLogout.addEventListener('click', function() {
            logoutModal.classList.remove('show');
        });

        logoutModal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('show');
            }
        });
    }

    console.log('🍔 Aldis Burger layout loaded!');
    console.log('🛒 Cart items: <?php echo e($cartCount); ?>');
});
</script>

</body>
</html><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/layouts/user-app.blade.php ENDPATH**/ ?>