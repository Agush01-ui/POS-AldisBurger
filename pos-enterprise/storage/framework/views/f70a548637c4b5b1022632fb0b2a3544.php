

<?php $__env->startSection('content'); ?>
<style>
    /* ===== ROOT VARIABLES ===== */
    :root {
        --primary: #F59E0B;
        --primary-light: #FBBF24;
        --primary-lighter: #FCD34D;
        --primary-lightest: #FEF3C7;
        --primary-dark: #D97706;
        --secondary: #EF4444;
        --dark: #111827;
        --dark-secondary: #1F2937;
        --text-primary: #1F2937;
        --text-secondary: #6B7280;
        --text-muted: #9CA3AF;
        --white: #FFFFFF;
        --shadow-sm: 0 2px 8px rgba(245, 158, 11, 0.08);
        --shadow-md: 0 4px 20px rgba(245, 158, 11, 0.12);
        --shadow-lg: 0 8px 40px rgba(245, 158, 11, 0.18);
        --shadow-xl: 0 12px 60px rgba(245, 158, 11, 0.25);
        --radius-sm: 10px;
        --radius-md: 16px;
        --radius-lg: 24px;
        --radius-xl: 32px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ===== NAVBAR ===== */
    .navbar-dark {
        background: var(--dark);
        padding: 10px 0;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        transition: var(--transition);
        border-bottom: 2px solid rgba(245, 158, 11, 0.15);
    }
    .navbar-dark.scrolled {
        background: rgba(17, 24, 39, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 30px rgba(0,0,0,0.3);
    }
    .navbar-dark .nav-link {
        color: rgba(255,255,255,0.8);
        transition: var(--transition);
        font-weight: 500;
        font-size: 0.85rem;
        padding: 6px 14px;
        border-radius: var(--radius-sm);
        text-decoration: none;
    }
    .navbar-dark .nav-link:hover {
        color: var(--primary);
        background: rgba(245, 158, 11, 0.1);
    }
    .navbar-dark .nav-link.active {
        color: var(--primary);
        background: rgba(245, 158, 11, 0.15);
    }
    .navbar-dark .brand {
        color: white;
        font-size: 1.2rem;
        font-weight: 800;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .navbar-dark .brand span {
        color: var(--primary);
    }
    .navbar-dark .brand small {
        font-size: 0.55rem;
        font-weight: 400;
        color: rgba(255,255,255,0.4);
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .navbar-dark .profile-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        color: white;
        text-decoration: none;
        padding: 4px 12px;
        border-radius: 50px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        transition: var(--transition);
        cursor: pointer;
        position: relative;
    }
    .navbar-dark .profile-btn:hover {
        background: rgba(245, 158, 11, 0.15);
        border-color: var(--primary);
    }
    .navbar-dark .profile-btn .avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark);
        font-weight: 700;
        font-size: 0.75rem;
        overflow: hidden;
    }
    .navbar-dark .profile-btn .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .navbar-dark .profile-btn .name {
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* ===== PROFILE DROPDOWN ===== */
    .profile-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: var(--dark);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: var(--radius-md);
        padding: 8px 0;
        min-width: 200px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.4);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: var(--transition);
        z-index: 1001;
    }
    .profile-dropdown.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    .profile-dropdown .dropdown-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 20px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: var(--transition);
        font-size: 0.85rem;
        border: none;
        background: none;
        width: 100%;
        cursor: pointer;
        text-align: left;
    }
    .profile-dropdown .dropdown-item:hover {
        background: rgba(245, 158, 11, 0.1);
        color: var(--primary);
    }
    .profile-dropdown .dropdown-item .icon {
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }
    .profile-dropdown .dropdown-divider {
        height: 1px;
        background: rgba(255,255,255,0.05);
        margin: 4px 12px;
    }
    .profile-dropdown .dropdown-user {
        padding: 12px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        margin-bottom: 4px;
    }
    .profile-dropdown .dropdown-user .name {
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .profile-dropdown .dropdown-user .email {
        color: rgba(255,255,255,0.5);
        font-size: 0.75rem;
    }

    /* ===== HERO ===== */
    .hero-section {
        min-height: 100vh;
        background: linear-gradient(135deg, rgba(17, 24, 39, 0.92) 0%, rgba(17, 24, 39, 0.7) 50%, rgba(17, 24, 39, 0.4) 100%),
                    url('https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=1600&q=80') center/cover no-repeat;
        position: relative;
        display: flex;
        align-items: center;
        padding-top: 60px;
    }
    .hero-section::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 150px;
        background: linear-gradient(to top, #FEFCF8, transparent);
        z-index: 1;
    }
    .hero-content {
        position: relative;
        z-index: 2;
        padding: 30px 0;
    }
    .hero-badge {
        display: inline-block;
        background: rgba(245, 158, 11, 0.2);
        backdrop-filter: blur(10px);
        padding: 4px 18px;
        border-radius: 50px;
        color: var(--primary);
        font-weight: 600;
        font-size: 0.8rem;
        border: 1px solid rgba(245, 158, 11, 0.2);
        animation: pulse-badge 2s infinite;
    }
    @keyframes pulse-badge {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    .hero-title {
        font-size: 3.8rem;
        font-weight: 800;
        color: white;
        line-height: 1.1;
        text-shadow: 0 2px 30px rgba(0,0,0,0.3);
        margin-top: 12px;
    }
    .hero-title span {
        color: var(--primary);
    }
    .hero-subtitle {
        color: rgba(255,255,255,0.85);
        font-size: 1.05rem;
        max-width: 500px;
        margin-top: 10px;
        line-height: 1.7;
    }
    .hero-stats {
        display: flex;
        gap: 30px;
        margin-top: 24px;
    }
    .hero-stats .stat {
        color: white;
    }
    .hero-stats .stat .number {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--primary);
    }
    .hero-stats .stat .label {
        color: rgba(255,255,255,0.7);
        font-size: 0.75rem;
    }
    .btn-primary {
        background: var(--primary);
        color: var(--dark);
        padding: 12px 32px;
        border-radius: var(--radius-md);
        font-weight: 700;
        border: none;
        transition: var(--transition);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        text-decoration: none;
    }
    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(245, 158, 11, 0.3);
        color: white;
    }
    .btn-outline {
        background: transparent;
        color: white;
        padding: 12px 32px;
        border-radius: var(--radius-md);
        font-weight: 700;
        border: 2px solid rgba(255,255,255,0.3);
        transition: var(--transition);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        text-decoration: none;
    }
    .btn-outline:hover {
        background: rgba(255,255,255,0.1);
        transform: translateY(-3px);
        border-color: var(--primary);
    }

    /* ===== SCROLL ANIMATIONS ===== */
    .fade-up {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .fade-up.visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* ===== PRODUCT CARDS ===== */
    .product-card {
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid #FEF3C7;
        transition: var(--transition);
        overflow: hidden;
        position: relative;
        cursor: pointer;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary);
    }
    .product-card .card-image {
        height: 180px;
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4.5rem;
        position: relative;
        overflow: hidden;
    }
    .product-card .card-image .badge-populer {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--secondary);
        color: white;
        padding: 3px 12px;
        border-radius: 50px;
        font-size: 0.65rem;
        font-weight: 700;
        animation: pulse-badge 2s infinite;
    }
    .product-card .card-body {
        padding: 16px 18px;
    }
    .product-card .card-body h3 {
        font-weight: 700;
        font-size: 1rem;
        color: var(--text-primary);
    }
    .product-card .card-body .price {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--primary-dark);
        margin-top: 6px;
    }
    .product-card .card-body .btn-add {
        width: 100%;
        margin-top: 12px;
        background: var(--primary);
        color: var(--dark);
        padding: 10px;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 0.85rem;
        transition: var(--transition);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .product-card .card-body .btn-add:hover {
        background: var(--primary-dark);
        color: white;
        transform: scale(1.02);
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
    }

    /* ===== GALLERY ===== */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }
    .gallery-item {
        border-radius: var(--radius-lg);
        overflow: hidden;
        position: relative;
        cursor: pointer;
        transition: var(--transition);
        aspect-ratio: 4/3;
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
    }
    .gallery-item:hover {
        transform: scale(1.03);
        box-shadow: var(--shadow-xl);
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .gallery-item .overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 16px;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        color: white;
        opacity: 0;
        transition: var(--transition);
    }
    .gallery-item:hover .overlay {
        opacity: 1;
    }
    .gallery-item .overlay h4 {
        font-weight: 700;
        font-size: 0.9rem;
    }
    .gallery-item .overlay p {
        font-size: 0.7rem;
        opacity: 0.8;
    }

    /* ===== FEATURES ===== */
    .feature-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 28px;
        text-align: center;
        border: 1px solid #FEF3C7;
        transition: var(--transition);
        cursor: pointer;
    }
    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
    }
    .feature-card .icon {
        font-size: 3rem;
        display: block;
        margin-bottom: 10px;
    }
    .feature-card h3 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .feature-card p {
        font-size: 0.85rem;
        color: var(--text-secondary);
        margin-top: 2px;
    }

    /* ===== TESTIMONIAL ===== */
    .testimonial-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 24px;
        border: 1px solid #FEF3C7;
        transition: var(--transition);
        position: relative;
    }
    .testimonial-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-lg);
        border-color: var(--primary);
    }
    .testimonial-card .stars {
        color: var(--primary);
        font-size: 1.1rem;
        letter-spacing: 2px;
    }
    .testimonial-card .quote {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-top: 10px;
        font-style: italic;
        line-height: 1.6;
    }
    .testimonial-card .author {
        margin-top: 12px;
        font-weight: 700;
        color: var(--text-primary);
        font-size: 0.9rem;
    }
    .testimonial-card .author span {
        font-weight: 400;
        color: var(--text-muted);
        font-size: 0.8rem;
    }

    /* ===== FOOTER KUNING ===== */
    .footer-yellow {
        background: linear-gradient(135deg, #F59E0B, #FBBF24);
        color: var(--dark);
        padding: 40px 0 20px;
    }
    .footer-yellow .brand {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--dark);
    }
    .footer-yellow .brand span {
        color: white;
    }
    .footer-yellow .desc {
        color: rgba(17, 24, 39, 0.7);
        margin-top: 4px;
        font-size: 0.9rem;
    }
    .footer-yellow h4 {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 12px;
        font-size: 0.95rem;
    }
    .footer-yellow ul {
        list-style: none;
        padding: 0;
    }
    .footer-yellow ul li {
        margin-bottom: 5px;
    }
    .footer-yellow ul li a {
        color: rgba(17, 24, 39, 0.7);
        text-decoration: none;
        transition: var(--transition);
        font-size: 0.85rem;
    }
    .footer-yellow ul li a:hover {
        color: var(--dark);
        padding-left: 6px;
    }
    .footer-yellow ul li span {
        color: rgba(17, 24, 39, 0.7);
        font-size: 0.85rem;
    }
    .footer-yellow .social-icons {
        display: flex;
        gap: 8px;
        margin-top: 10px;
    }
    .footer-yellow .social-icons a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(17, 24, 39, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dark);
        transition: var(--transition);
        text-decoration: none;
        font-size: 1rem;
    }
    .footer-yellow .social-icons a:hover {
        background: var(--dark);
        color: var(--primary);
        transform: translateY(-3px);
    }
    .footer-yellow .btn-wa-footer {
        background: #25D366;
        color: white;
        padding: 6px 18px;
        border-radius: 50px;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        font-size: 0.8rem;
        margin-top: 4px;
    }
    .footer-yellow .btn-wa-footer:hover {
        background: #1DA851;
        transform: scale(1.05);
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.3);
    }
    .footer-yellow .footer-bottom {
        border-top: 2px solid rgba(17, 24, 39, 0.1);
        padding-top: 14px;
        margin-top: 24px;
        text-align: center;
        color: rgba(17, 24, 39, 0.6);
        font-size: 0.8rem;
    }

    /* ===== FLOATING WHATSAPP ===== */
    .wa-float {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 999;
        animation: pulse-wa 2s infinite;
    }
    .wa-float a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        background: #25D366;
        border-radius: 50%;
        color: white;
        font-size: 1.6rem;
        box-shadow: 0 4px 30px rgba(37, 211, 102, 0.4);
        transition: var(--transition);
        text-decoration: none;
    }
    .wa-float a:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 40px rgba(37, 211, 102, 0.5);
    }
    @keyframes pulse-wa {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        .hero-stats {
            gap: 20px;
            flex-wrap: wrap;
        }
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .navbar-dark .nav-link {
            font-size: 0.8rem;
            padding: 4px 10px;
        }
        .hero-section {
            min-height: 80vh;
            padding-top: 70px;
        }
        .footer-yellow .social-icons {
            justify-content: center;
        }
        .profile-dropdown {
            right: -20px;
            min-width: 180px;
        }
    }
    @media (max-width: 480px) {
        .hero-title {
            font-size: 1.8rem;
        }
        .btn-primary, .btn-outline {
            padding: 10px 20px;
            font-size: 0.85rem;
        }
        .wa-float {
            bottom: 20px;
            right: 20px;
        }
        .wa-float a {
            width: 46px;
            height: 46px;
            font-size: 1.3rem;
        }
        .navbar-dark .brand {
            font-size: 1rem;
        }
        .navbar-dark .profile-btn .name {
            display: none;
        }
        .gallery-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .gallery-item .overlay {
            padding: 10px;
        }
        .gallery-item .overlay h4 {
            font-size: 0.75rem;
        }
        .gallery-item .overlay p {
            display: none;
        }
        .profile-dropdown {
            right: -10px;
            min-width: 160px;
        }
        .profile-dropdown .dropdown-item {
            padding: 8px 14px;
            font-size: 0.8rem;
        }
    }
</style>

<!-- ===== NAVBAR ===== -->
<nav class="navbar-dark" id="navbar">
    <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
        <a href="#" class="brand">
            🍔 ALDIS<span>BURGER</span>
            <small>| Fresh & Fast</small>
        </a>
        <div class="hidden md:flex items-center gap-1">
            <a href="#menu" class="nav-link active">Menu</a>
            <a href="#tentang" class="nav-link">Tentang</a>
            <a href="#gallery" class="nav-link">Galeri</a>
            <a href="#lokasi" class="nav-link">Lokasi</a>
            
            <?php if(auth()->guard()->check()): ?>
            <div class="relative">
                <button class="profile-btn" id="profileBtn">
                    <span class="avatar">
                        <?php if(Auth::user()->avatar): ?>
                        <img src="<?php echo e(asset('storage/'.Auth::user()->avatar)); ?>" alt="Avatar">
                        <?php else: ?>
                        <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                        <?php endif; ?>
                    </span>
                    <span class="name"><?php echo e(Auth::user()->name); ?></span>
                    <span class="text-xs text-white/50 ml-1">▼</span>
                </button>
                
                <!-- Profile Dropdown -->
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-user">
                        <div class="name"><?php echo e(Auth::user()->name); ?></div>
                        <div class="email"><?php echo e(Auth::user()->email); ?></div>
                    </div>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); alert('Fitur Profile sedang dalam pengembangan');">
                        <span class="icon">👤</span> Kelola Profile
                    </a>
                    <a href="#" class="dropdown-item" onclick="event.preventDefault(); alert('Fitur Ubah Password sedang dalam pengembangan');">
                        <span class="icon">🔒</span> Ubah Password
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="width:100%;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="dropdown-item" style="color: #EF4444;">
                            <span class="icon">🚪</span> Logout
                        </button>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="profile-btn">
                <span class="avatar">👤</span>
                <span class="name">Login</span>
            </a>
            <?php endif; ?>
        </div>
        
        <!-- Mobile -->
        <div class="md:hidden flex items-center gap-2">
            <?php if(auth()->guard()->check()): ?>
            <button class="profile-btn" id="mobileProfileBtn" style="padding:4px 10px;">
                <span class="avatar" style="width:28px;height:28px;font-size:0.7rem;">
                    <?php if(Auth::user()->avatar): ?>
                    <img src="<?php echo e(asset('storage/'.Auth::user()->avatar)); ?>" alt="Avatar">
                    <?php else: ?>
                    <?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?>

                    <?php endif; ?>
                </span>
            </button>
            <?php endif; ?>
            <button id="mobileMenuBtn" class="text-white text-2xl">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden hidden bg-dark/95 px-4 py-4 border-t border-primary/20">
        <div class="flex flex-col gap-1">
            <a href="#menu" class="nav-link active">Menu</a>
            <a href="#tentang" class="nav-link">Tentang</a>
            <a href="#gallery" class="nav-link">Galeri</a>
            <a href="#lokasi" class="nav-link">Lokasi</a>
            <?php if(auth()->guard()->check()): ?>
            <div class="border-t border-white/10 pt-2 mt-2">
                <a href="#" class="nav-link" onclick="event.preventDefault(); alert('Fitur Profile sedang dalam pengembangan');">👤 Profile</a>
                <a href="#" class="nav-link" onclick="event.preventDefault(); alert('Fitur Ubah Password sedang dalam pengembangan');">🔒 Ubah Password</a>
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="nav-link w-full text-left" style="color:#EF4444;">🚪 Logout</button>
                </form>
            </div>
            <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="nav-link">👤 Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- ===== HERO ===== -->
<section class="hero-section">
    <div class="max-w-7xl mx-auto px-4">
        <div class="hero-content max-w-2xl">
            <div class="hero-badge">⚡ Spesial Hari Ini</div>
            <h1 class="hero-title">
                Fresh Burger, <br><span>Fast Service</span>
            </h1>
            <p class="hero-subtitle">
                Burger premium dengan bahan berkualitas, pelayanan cepat, 
                dan cita rasa terbaik untuk seluruh pelanggan Aldis Burger.
            </p>
            <div class="hero-stats">
                <div class="stat">
                    <div class="number">20+</div>
                    <div class="label">Varian Menu</div>
                </div>
                <div class="stat">
                    <div class="number">500+</div>
                    <div class="label">Pesanan</div>
                </div>
                <div class="stat">
                    <div class="number">4.9★</div>
                    <div class="label">Rating</div>
                </div>
            </div>
            <div class="flex flex-wrap gap-4 mt-8">
                <a href="#menu" class="btn-primary">
                    🍔 Pesan Sekarang
                </a>
                <a href="#tentang" class="btn-outline">
                    Lihat Menu
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== MENU FAVORIT ===== -->
<section id="menu" class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center mb-12 fade-up">
        <span class="text-primary font-semibold text-sm uppercase tracking-wider">Menu Kami</span>
        <h2 class="text-4xl font-bold text-slate-800 mt-2">Pilih Burger Favoritmu</h2>
        <p class="text-slate-500 mt-2">Menu terbaik pilihan pelanggan Aldis Burger</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="product-card fade-up">
            <div class="card-image">
                🍔
                <?php if($loop->first): ?>
                <span class="badge-populer">⭐ Populer</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <h3><?php echo e($product->nama_produk); ?></h3>
                <p class="text-slate-400 text-sm"><?php echo e($product->kode_produk ?? '#' . $product->id); ?></p>
                <div class="price">Rp <?php echo e(number_format($product->harga, 0, ',', '.')); ?></div>
                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-add">
                        🛒 Tambah Keranjang
                    </button>
                </form>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<!-- ===== KEUNGGULAN ===== -->
<section id="tentang" class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12 fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Keunggulan</span>
            <h2 class="text-4xl font-bold text-slate-800 mt-2">Kenapa Aldis Burger?</h2>
        </div>
        <div class="grid md:grid-cols-4 gap-6">
            <div class="feature-card fade-up">
                <span class="icon">🚚</span>
                <h3>Fast Delivery</h3>
                <p>Pesanan sampai cepat</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay: 0.1s;">
                <span class="icon">🍔</span>
                <h3>Fresh Ingredients</h3>
                <p>Bahan berkualitas</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay: 0.2s;">
                <span class="icon">⭐</span>
                <h3>Best Quality</h3>
                <p>Cita rasa terbaik</p>
            </div>
            <div class="feature-card fade-up" style="transition-delay: 0.3s;">
                <span class="icon">💬</span>
                <h3>Support 24/7</h3>
                <p>Layanan siap membantu</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== GALLERY ===== -->
<section id="gallery" class="bg-amber-50/30 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12 fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Galeri</span>
            <h2 class="text-4xl font-bold text-slate-800 mt-2">Menu Aldis Burger</h2>
            <p class="text-slate-500 mt-2">Nikmati kelezatan burger pilihan kami</p>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item fade-up">
                <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=600&q=80" alt="Cheese Burger">
                <div class="overlay">
                    <h4>🍔 Cheese Burger</h4>
                    <p>Burger keju meleleh</p>
                </div>
            </div>
            <div class="gallery-item fade-up" style="transition-delay: 0.1s;">
                <img src="https://images.unsplash.com/photo-1553979459-d2229ba7432b?w=600&q=80" alt="Double Burger">
                <div class="overlay">
                    <h4>🍔 Double Burger</h4>
                    <p>Daging sapi double</p>
                </div>
            </div>
            <div class="gallery-item fade-up" style="transition-delay: 0.2s;">
                <img src="https://images.unsplash.com/photo-1586190848861-99aa4a171e90?w=600&q=80" alt="Burger with Fries">
                <div class="overlay">
                    <h4>🍟 Burger & Fries</h4>
                    <p>Paket lengkap</p>
                </div>
            </div>
            <div class="gallery-item fade-up" style="transition-delay: 0.3s;">
                <img src="https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?w=600&q=80" alt="Chicken Burger">
                <div class="overlay">
                    <h4>🍗 Chicken Burger</h4>
                    <p>Burger ayam crispy</p>
                </div>
            </div>
            <div class="gallery-item fade-up" style="transition-delay: 0.4s;">
                <img src="https://images.unsplash.com/photo-1586816001966-79b736744398?w=600&q=80" alt="Veggie Burger">
                <div class="overlay">
                    <h4>🥬 Veggie Burger</h4>
                    <p>Burger sayuran segar</p>
                </div>
            </div>
            <div class="gallery-item fade-up" style="transition-delay: 0.5s;">
                <img src="https://images.unsplash.com/photo-1606755962773-d324e0a13086?w=600&q=80" alt="Burger Set">
                <div class="overlay">
                    <h4>🍽️ Burger Set</h4>
                    <p>Paket hemat</p>
                </div>
            </div>
            <div class="gallery-item fade-up" style="transition-delay: 0.6s;">
                <img src="https://images.unsplash.com/photo-1551782450-a2132b4ba21d?w=600&q=80" alt="Special Burger">
                <div class="overlay">
                    <h4>🔥 Special Burger</h4>
                    <p>Menu spesial edisi terbatas</p>
                </div>
            </div>
            <div class="gallery-item fade-up" style="transition-delay: 0.7s;">
                <img src="https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?w=600&q=80" alt="Burger Combo">
                <div class="overlay">
                    <h4>🍔 Burger Combo</h4>
                    <p>Paket komplit dengan minuman</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIAL ===== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12 fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Testimonial</span>
            <h2 class="text-4xl font-bold text-slate-800 mt-2">Happy Customers Says</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="testimonial-card fade-up">
                <div class="stars">★★★★★</div>
                <p class="quote">"Burgernya enak banget dan pelayanan cepat. Pasti order lagi."</p>
                <div class="author">Agus Saputra <span>- Pelanggan Setia</span></div>
            </div>
            <div class="testimonial-card fade-up" style="transition-delay: 0.1s;">
                <div class="stars">★★★★★</div>
                <p class="quote">"Harga terjangkau dan rasanya premium. Recommended!"</p>
                <div class="author">Kevin <span>- Food Blogger</span></div>
            </div>
            <div class="testimonial-card fade-up" style="transition-delay: 0.2s;">
                <div class="stars">★★★★★</div>
                <p class="quote">"Tempat favorit untuk pesan burger bersama teman-teman."</p>
                <div class="author">Dian <span>- Mahasiswa</span></div>
            </div>
        </div>
    </div>
</section>

<!-- ===== LOKASI ===== -->
<section id="lokasi" class="bg-amber-50/30 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12 fade-up">
            <span class="text-primary font-semibold text-sm uppercase tracking-wider">Lokasi</span>
            <h2 class="text-4xl font-bold text-slate-800 mt-2">Datang Langsung</h2>
            <p class="text-slate-500 mt-2">Kunjungi lokasi Aldis Burger dan nikmati burger favoritmu langsung di tempat.</p>
        </div>
        <div class="grid lg:grid-cols-2 gap-12">
            <div class="fade-up">
                <h3 class="text-2xl font-bold text-slate-800">Aldis Burger Cilandak Timur</h3>
                <p class="text-slate-500 mt-4 leading-relaxed">
                    Jl. H. Mahbub No.11, RT.10/RW.3, Cilandak Timur, Pasar Minggu, Jakarta Selatan 12560
                </p>
                <div class="mt-6 space-y-3">
                    <div class="flex items-center gap-3 text-slate-600">
                        <span class="text-xl">📍</span> Parkir Luas
                    </div>
                    <div class="flex items-center gap-3 text-slate-600">
                        <span class="text-xl">📶</span> Free WiFi
                    </div>
                    <div class="flex items-center gap-3 text-slate-600">
                        <span class="text-xl">🍔</span> Tempat Nongkrong Nyaman
                    </div>
                    <div class="flex items-center gap-3 text-slate-600">
                        <span class="text-xl">🕘</span> Buka Setiap Hari 09.00 - 23.00
                    </div>
                </div>
                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="https://maps.google.com/?q=Jl+H+Mahbub+No+11+Cilandak+Timur+Jakarta+Selatan" target="_blank" class="btn-primary inline-flex">
                        📍 Buka Google Maps
                    </a>
                    <a href="https://wa.me/6282136892742" target="_blank" class="btn-whatsapp" style="background:#25D366; color:white; padding:12px 32px; border-radius:var(--radius-md); font-weight:700; display:inline-flex; align-items:center; gap:8px; text-decoration:none; transition:var(--transition); font-size:0.95rem;">
                        <i class="fab fa-whatsapp"></i> Order via WA
                    </a>
                </div>
            </div>
            <div class="fade-up">
                <iframe class="w-full h-[400px] rounded-2xl shadow-lg" loading="lazy" allowfullscreen src="https://maps.google.com/maps?q=Jl%20H%20Mahbub%20No%2011%20Cilandak%20Timur%20Jakarta%20Selatan&t=&z=15&ie=UTF8&iwloc=&output=embed"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- ===== FOOTER KUNING ===== -->
<footer class="footer-yellow">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <div class="brand">🍔 ALDIS<span>BURGER</span></div>
                <p class="desc">Fresh Burger, Fast Service</p>
                <div class="social-icons">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="https://wa.me/6282136892742" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div>
                <h4>Menu</h4>
                <ul>
                    <li><a href="#">Burger</a></li>
                    <li><a href="#">Snack</a></li>
                    <li><a href="#">Minuman</a></li>
                </ul>
            </div>
            <div>
                <h4>Informasi</h4>
                <ul>
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Syarat & Ketentuan</a></li>
                </ul>
            </div>
            <div>
                <h4>Kontak</h4>
                <ul>
                    <li><span>📞 0812-3456-7890</span></li>
                    <li><span>📧 aldisburger@email.com</span></li>
                    <li><span>📍 Jakarta Selatan</span></li>
                    <li>
                        <a href="https://wa.me/6282136892742" target="_blank" class="btn-wa-footer">
                            <i class="fab fa-whatsapp"></i> Order via WA
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            © 2026 Aldis Burger. All Rights Reserved. Developed with ❤️
        </div>
    </div>
</footer>

<!-- ===== FLOATING WHATSAPP ===== -->
<div class="wa-float">
    <a href="https://wa.me/6282136892742" target="_blank" aria-label="Chat via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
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

    // ===== PROFILE DROPDOWN =====
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });
    }

    // ===== MOBILE MENU =====
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
            this.querySelector('i').classList.toggle('fa-bars');
            this.querySelector('i').classList.toggle('fa-xmark');
        });

        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
                mobileBtn.querySelector('i').classList.remove('fa-xmark');
                mobileBtn.querySelector('i').classList.add('fa-bars');
            });
        });
    }

    // ===== MOBILE PROFILE =====
    const mobileProfileBtn = document.getElementById('mobileProfileBtn');
    if (mobileProfileBtn) {
        mobileProfileBtn.addEventListener('click', function() {
            // Toggle mobile menu jika ada
            if (mobileMenu) {
                mobileMenu.classList.toggle('hidden');
                if (mobileBtn) {
                    mobileBtn.querySelector('i').classList.toggle('fa-bars');
                    mobileBtn.querySelector('i').classList.toggle('fa-xmark');
                }
            }
        });
    }

    // ===== SCROLL ANIMATION =====
    const fadeElements = document.querySelectorAll('.fade-up');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    fadeElements.forEach(el => observer.observe(el));

    // ===== SMOOTH SCROLL =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ===== COUNTER ANIMATION =====
    const counters = document.querySelectorAll('.hero-stats .number');
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const text = el.textContent;
                const target = parseInt(text);
                if (!isNaN(target)) {
                    let current = 0;
                    const increment = Math.ceil(target / 30);
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        el.textContent = current + (text.includes('+') ? '+' : '');
                    }, 30);
                }
                counterObserver.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(el => counterObserver.observe(el));

    console.log('🍔 Aldis Burger landing page loaded!');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user-app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/user/dashboard.blade.php ENDPATH**/ ?>