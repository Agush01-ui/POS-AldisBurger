

<?php $__env->startSection('content'); ?>
<style>
    /* ===== ROOT VARIABLES ===== */
    :root {
        --primary: #4F8CF7;
        --primary-light: #7BA9F9;
        --primary-lighter: #E8F0FE;
        --primary-dark: #3A7BD5;
        --secondary: #6C5CE7;
        --success: #00B894;
        --danger: #FF6B6B;
        --warning: #FDCB6E;
        --bg-main: #F0F7FF;
        --shadow-sm: 0 2px 8px rgba(79, 140, 247, 0.08);
        --shadow-md: 0 4px 20px rgba(79, 140, 247, 0.12);
        --shadow-lg: 0 8px 40px rgba(79, 140, 247, 0.18);
        --shadow-xl: 0 12px 60px rgba(79, 140, 247, 0.25);
        --radius-sm: 12px;
        --radius-md: 16px;
        --radius-lg: 24px;
        --radius-xl: 32px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ===== SCROLLBAR ===== */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: var(--bg-main); border-radius: 10px; }
    ::-webkit-scrollbar-thumb { background: var(--primary-light); border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--primary); }

    /* ===== LAYOUT ===== */
    .pos-container {
        display: flex;
        height: calc(100vh - 80px);
        gap: 20px;
        padding: 20px;
        background: var(--bg-main);
        position: relative;
        overflow: hidden;
    }

    /* ===== MAIN CONTENT ===== */
    .main-content {
        flex: 1;
        overflow-y: auto;
        padding-right: 8px;
        transition: var(--transition);
        min-width: 0;
    }

    /* ===== HEADER ===== */
    .pos-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        border-radius: var(--radius-lg);
        padding: 28px 32px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }
    .pos-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .pos-header::after {
        content: '';
        position: absolute;
        bottom: -60%;
        left: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .pos-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        position: relative;
        z-index: 1;
        letter-spacing: -0.5px;
    }
    .pos-header p {
        color: rgba(255,255,255,0.85);
        margin-top: 4px;
        font-size: 1rem;
        position: relative;
        z-index: 1;
    }
    .pos-header .header-stats {
        display: flex;
        gap: 24px;
        margin-top: 16px;
        position: relative;
        z-index: 1;
        flex-wrap: wrap;
    }
    .pos-header .header-stats span {
        color: rgba(255,255,255,0.9);
        font-size: 0.9rem;
        background: rgba(255,255,255,0.15);
        padding: 6px 16px;
        border-radius: 20px;
        backdrop-filter: blur(10px);
    }

    /* ===== PRODUCT SECTION ===== */
    .product-section {
        background: white;
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid rgba(79, 140, 247, 0.06);
    }

    /* ===== TOOLBAR ===== */
    .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }
    .toolbar-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .toolbar-left h2 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1a2634;
    }
    .toolbar-left .badge-count {
        background: var(--primary-lighter);
        color: var(--primary);
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .search-box {
        position: relative;
        width: 280px;
    }
    .search-box input {
        width: 100%;
        padding: 10px 16px 10px 44px;
        border: 2px solid #E8EDF5;
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        transition: var(--transition);
        background: #F8FAFE;
        color: #1a2634;
    }
    .search-box input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 140, 247, 0.1);
        background: white;
    }
    .search-box .icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #A0B4C8;
        font-size: 1.1rem;
    }

    /* ===== CATEGORY FILTERS ===== */
    .category-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .category-btn {
        padding: 8px 20px;
        border: 2px solid #E8EDF5;
        border-radius: var(--radius-md);
        background: white;
        color: #5A6F84;
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .category-btn:hover {
        border-color: var(--primary-light);
        color: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }
    .category-btn.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        box-shadow: 0 4px 16px rgba(79, 140, 247, 0.3);
    }
    .category-btn .emoji {
        font-size: 1rem;
    }

    /* ===== PRODUCT GRID ===== */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
    }
    .product-card {
        background: white;
        border-radius: var(--radius-md);
        overflow: hidden;
        border: 2px solid #F0F4FA;
        transition: var(--transition);
        cursor: pointer;
        position: relative;
        animation: fadeUp 0.4s ease forwards;
        opacity: 0;
    }
    .product-card:hover {
        transform: translateY(-6px);
        border-color: var(--primary-light);
        box-shadow: var(--shadow-md);
    }
    .product-card .image-wrap {
        height: 160px;
        background: linear-gradient(135deg, #F0F7FF 0%, #E8F0FE 100%);
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
    }
    .product-card .image-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-card .badge-category {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(79, 140, 247, 0.9);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
    }
    .product-card .badge-best {
        position: absolute;
        top: 10px;
        left: 10px;
        background: linear-gradient(135deg, #FDCB6E, #F39C12);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(253, 203, 110, 0.4);
    }
    .product-card .body {
        padding: 14px 16px 16px;
    }
    .product-card .body .name {
        font-weight: 700;
        font-size: 0.95rem;
        color: #1a2634;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .product-card .body .meta {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: #8A9FB4;
        margin-bottom: 6px;
    }
    .product-card .body .price {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--primary);
    }
    .product-card .body .btn-add {
        width: 100%;
        margin-top: 10px;
        padding: 10px;
        background: var(--primary);
        color: white;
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
    .product-card .body .btn-add:hover {
        background: var(--primary-dark);
        transform: scale(1.02);
        box-shadow: 0 4px 16px rgba(79, 140, 247, 0.3);
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .product-card:nth-child(1) { animation-delay: 0.02s; }
    .product-card:nth-child(2) { animation-delay: 0.04s; }
    .product-card:nth-child(3) { animation-delay: 0.06s; }
    .product-card:nth-child(4) { animation-delay: 0.08s; }
    .product-card:nth-child(5) { animation-delay: 0.10s; }
    .product-card:nth-child(6) { animation-delay: 0.12s; }
    .product-card:nth-child(7) { animation-delay: 0.14s; }
    .product-card:nth-child(8) { animation-delay: 0.16s; }

    /* ===== SIDEBAR CART ===== */
    .sidebar-cart {
        width: 380px;
        min-width: 380px;
        max-width: 380px;
        background: white;
        border-radius: var(--radius-lg);
        padding: 24px;
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(79, 140, 247, 0.06);
        display: flex;
        flex-direction: column;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        height: 100%;
        max-height: 100%;
    }
    .sidebar-cart.collapsed {
        width: 0 !important;
        min-width: 0 !important;
        max-width: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        overflow: hidden !important;
        flex-shrink: 0 !important;
    }
    .sidebar-cart.collapsed .sidebar-toggle {
        left: -14px !important;
    }

    .sidebar-toggle {
        position: absolute;
        left: -14px;
        top: 30px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: white;
        border: 2px solid #E8EDF5;
        color: #5A6F84;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        z-index: 100;
        font-size: 0.8rem;
        box-shadow: var(--shadow-md);
        padding: 0;
        line-height: 1;
    }
    .sidebar-toggle:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: scale(1.1);
        box-shadow: var(--shadow-lg);
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        flex-shrink: 0;
        padding-bottom: 12px;
        border-bottom: 2px solid #F0F4FA;
    }
    .sidebar-header h2 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1a2634;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sidebar-header .count-badge {
        background: var(--primary-lighter);
        color: var(--primary);
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .sidebar-header .clear-btn {
        color: var(--danger);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        background: none;
        border: none;
        padding: 4px 8px;
        border-radius: 6px;
    }
    .sidebar-header .clear-btn:hover { 
        background: #FFF0F0;
        opacity: 0.8; 
    }

    /* ===== CART ITEMS ===== */
    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding-right: 4px;
        margin-bottom: 12px;
        min-height: 120px;
        max-height: 320px;
    }
    .cart-empty {
        text-align: center;
        padding: 40px 0;
        color: #A0B4C8;
    }
    .cart-empty .emoji { font-size: 3rem; display: block; margin-bottom: 8px; }
    .cart-empty p { font-size: 0.9rem; }

    .cart-item {
        background: #F8FAFE;
        border-radius: var(--radius-sm);
        padding: 12px 14px;
        margin-bottom: 8px;
        border: 1px solid #EEF2F7;
        transition: var(--transition);
        animation: slideIn 0.3s ease;
    }
    .cart-item:hover { border-color: var(--primary-light); }
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .cart-item .top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .cart-item .item-name {
        font-weight: 600;
        font-size: 0.9rem;
        color: #1a2634;
    }
    .cart-item .item-price {
        font-weight: 700;
        color: var(--primary);
        font-size: 0.9rem;
    }
    .cart-item .bottom-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 6px;
    }
    .cart-item .qty-control {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cart-item .qty-control button {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: none;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cart-item .qty-control .btn-minus {
        background: #FFE8E8;
        color: var(--danger);
    }
    .cart-item .qty-control .btn-minus:hover { background: #FFD0D0; }
    .cart-item .qty-control .btn-plus {
        background: #E0F0FF;
        color: var(--primary);
    }
    .cart-item .qty-control .btn-plus:hover { background: #C8E4FF; }
    .cart-item .qty-control .qty-num {
        font-weight: 700;
        min-width: 24px;
        text-align: center;
        color: #1a2634;
        font-size: 0.95rem;
    }
    .cart-item .item-total {
        font-weight: 700;
        color: #1a2634;
        font-size: 0.9rem;
    }

    /* ===== SUMMARY ===== */
    .summary {
        border-top: 2px solid #EEF2F7;
        padding-top: 14px;
        flex-shrink: 0;
        background: white;
    }
    .summary .row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px 0;
        font-size: 0.9rem;
        color: #5A6F84;
    }
    .summary .row.total {
        font-size: 1.3rem;
        font-weight: 800;
        color: #1a2634;
        border-top: 2px solid #EEF2F7;
        margin-top: 6px;
        padding-top: 12px;
    }
    .summary .row.total .amount { color: var(--primary); }
    .summary .tax-toggle {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }
    .summary .tax-toggle input[type="checkbox"] {
        appearance: none;
        width: 42px;
        height: 24px;
        background: #D1D9E6;
        border-radius: 12px;
        position: relative;
        transition: var(--transition);
        cursor: pointer;
        flex-shrink: 0;
    }
    .summary .tax-toggle input[type="checkbox"]::after {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: var(--transition);
        box-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
    .summary .tax-toggle input[type="checkbox"]:checked {
        background: var(--primary);
    }
    .summary .tax-toggle input[type="checkbox"]:checked::after {
        left: 20px;
    }
    .summary .tax-toggle .label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #5A6F84;
        min-width: 32px;
    }
    .summary .tax-toggle .label.on { color: var(--success); }
    .summary .tax-toggle .label.off { color: var(--danger); }

    /* ===== CUSTOMER FORM ===== */
    .customer-form {
        margin-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex-shrink: 0;
        padding-top: 14px;
        border-top: 2px solid #EEF2F7;
    }
    .customer-form input,
    .customer-form select {
        padding: 11px 16px;
        border: 2px solid #E8EDF5;
        border-radius: var(--radius-sm);
        font-size: 0.9rem;
        transition: var(--transition);
        background: #F8FAFE;
        color: #1a2634;
        font-family: inherit;
        width: 100%;
        box-sizing: border-box;
    }
    .customer-form input:focus,
    .customer-form select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(79, 140, 247, 0.08);
        background: white;
    }
    .customer-form input::placeholder {
        color: #A0B4C8;
    }
    .customer-form .btn-checkout {
        padding: 14px;
        background: linear-gradient(135deg, var(--success), #00A884);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 4px;
        width: 100%;
    }
    .customer-form .btn-checkout:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 24px rgba(0, 184, 148, 0.35);
    }
    .customer-form .btn-checkout:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
        background: #A0B4C8;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .sidebar-cart { width: 340px; min-width: 340px; max-width: 340px; }
        .sidebar-cart.collapsed { width: 0 !important; min-width: 0 !important; max-width: 0 !important; }
    }
    @media (max-width: 768px) {
        .pos-container { 
            flex-direction: column; 
            height: auto; 
            padding: 12px; 
            gap: 16px; 
        }
        .sidebar-cart { 
            width: 100% !important; 
            min-width: 0 !important; 
            max-width: 100% !important;
            height: auto;
            max-height: 600px;
        }
        .sidebar-cart.collapsed { 
            display: none !important;
            width: 0 !important;
            min-width: 0 !important;
            max-width: 0 !important;
            padding: 0 !important;
            height: 0 !important;
            max-height: 0 !important;
        }
        .sidebar-toggle { display: none; }
        .search-box { width: 100%; }
        .product-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
        .toolbar { flex-direction: column; align-items: stretch; }
        .toolbar-left { justify-content: space-between; }
        .pos-header h1 { font-size: 1.8rem; }
        .pos-header .header-stats { flex-wrap: wrap; gap: 8px; }
        .cart-items { max-height: 200px; min-height: 80px; }
    }
    @media (max-width: 480px) {
        .product-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .product-card .image-wrap { height: 120px; font-size: 3rem; }
        .product-card .body { padding: 10px 12px 12px; }
        .product-card .body .name { font-size: 0.8rem; }
        .product-card .body .price { font-size: 1rem; }
        .category-btn { font-size: 0.75rem; padding: 6px 14px; }
        .pos-header { padding: 20px; }
        .pos-header h1 { font-size: 1.4rem; }
        .sidebar-cart { max-height: 500px; padding: 16px; }
        .customer-form input,
        .customer-form select { padding: 10px 14px; font-size: 0.85rem; }
    }

    /* ===== TOAST ===== */
    .toast {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #1a2634;
        color: white;
        padding: 16px 28px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.95rem;
        box-shadow: var(--shadow-xl);
        transform: translateY(120px);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 12px;
        max-width: 400px;
    }
    .toast.show {
        transform: translateY(0);
        opacity: 1;
    }
    .toast .emoji { font-size: 1.4rem; }
</style>

<!-- ===== MAIN CONTAINER ===== -->
<div class="pos-container" id="app">

    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content" id="mainContent">

        <!-- HEADER -->
        <div class="pos-header">
            <h1>🍔 POS Terminal</h1>
            <p>Sistem Kasir BurgerKu — Cepat, Mudah, dan Terpercaya</p>
            <div class="header-stats">
                <span>🕐 <?php echo e(now()->format('H:i')); ?></span>
                <span>📅 <?php echo e(now()->format('d F Y')); ?></span>
                <span id="totalItemsHeader">🛒 0 item</span>
            </div>
        </div>

        <!-- PRODUCT SECTION -->
        <div class="product-section">

            <!-- TOOLBAR -->
            <div class="toolbar">
                <div class="toolbar-left">
                    <h2>📦 Menu</h2>
                    <span class="badge-count" id="productCount"><?php echo e($products->count()); ?></span>
                </div>
                <div class="search-box">
                    <span class="icon">🔍</span>
                    <input type="text" id="searchProduct" placeholder="Cari produk..." autocomplete="off">
                </div>
            </div>

            <!-- CATEGORY FILTERS -->
            <div class="category-filters" id="categoryFilters">
                <button class="category-btn active" data-category="all">
                    <span class="emoji">🏠</span> Semua
                </button>
                <button class="category-btn" data-category="best">
                    <span class="emoji">⭐</span> Best Seller
                </button>
                <button class="category-btn" data-category="Burger">
                    <span class="emoji">🍔</span> Makanan
                </button>
                <button class="category-btn" data-category="Minuman">
                    <span class="emoji">🥤</span> Minuman
                </button>
                <button class="category-btn" data-category="Snack">
                    <span class="emoji">🍟</span> Snack
                </button>
            </div>

            <!-- PRODUCT GRID -->
            <div class="product-grid" id="productContainer">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-card" 
                     data-category="<?php echo e($product->category); ?>" 
                     data-best="<?php echo e($product->best_seller ? 1 : 0); ?>"
                     data-id="<?php echo e($product->id); ?>">
                    <div class="image-wrap">
                        <?php if($product->gambar): ?>
                        <img src="<?php echo e(asset('storage/'.$product->gambar)); ?>" alt="<?php echo e($product->nama_produk); ?>">
                        <?php else: ?>
                        🍔
                        <?php endif; ?>
                        <span class="badge-category"><?php echo e($product->category); ?></span>
                        <?php if($product->best_seller): ?>
                        <span class="badge-best">⭐ BEST</span>
                        <?php endif; ?>
                    </div>
                    <div class="body">
                        <div class="name product-name"><?php echo e($product->nama_produk); ?></div>
                        <div class="meta">
                            <span>📦 <?php echo e($product->stok); ?></span>
                            <span>🆔 #<?php echo e($product->id); ?></span>
                        </div>
                        <div class="price">Rp <?php echo e(number_format($product->harga, 0, ',', '.')); ?></div>
                        <button class="btn-add" onclick="addToCart('<?php echo e($product->id); ?>', '<?php echo e(addslashes($product->nama_produk)); ?>', <?php echo e($product->harga); ?>)">
                            🛒 Tambah
                        </button>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- EMPTY STATE -->
            <div id="emptyProduct" style="display:none; text-align:center; padding:40px 0; color:#A0B4C8;">
                <div style="font-size:3rem; margin-bottom:8px;">🔍</div>
                <p style="font-size:1rem;">Produk tidak ditemukan</p>
                <p style="font-size:0.85rem;">Coba kata kunci lain</p>
            </div>
        </div>
    </div>

    <!-- ===== SIDEBAR CART ===== -->
    <div class="sidebar-cart" id="sidebarCart">
        <!-- Toggle Button -->
        <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
            ◀
        </button>

        <!-- HEADER -->
        <div class="sidebar-header">
            <h2>
                🛒 Keranjang
                <span class="count-badge" id="cartCount">0</span>
            </h2>
            <button class="clear-btn" onclick="clearCart()">✕ Kosongkan</button>
        </div>

        <!-- CART ITEMS -->
        <div class="cart-items" id="cartItems">
            <div class="cart-empty">
                <span class="emoji">🛒</span>
                <p>Belum ada item</p>
                <p style="font-size:0.8rem; color:#C0D0E0;">Klik produk untuk menambah</p>
            </div>
        </div>

        <!-- SUMMARY -->
        <div class="summary">
            <div class="row">
                <span>Subtotal</span>
                <span id="subtotal">Rp 0</span>
            </div>
            <div class="row">
                <div class="tax-toggle">
                    <span>Pajak 11%</span>
                    <input type="checkbox" id="taxToggle" checked>
                    <span class="label on" id="taxLabel">ON</span>
                </div>
                <span id="tax">Rp 0</span>
            </div>
            <div class="row total">
                <span>Total</span>
                <span class="amount" id="total">Rp 0</span>
            </div>
        </div>

        <!-- CUSTOMER FORM -->
        <div class="customer-form">
            <input type="text" id="customerName" placeholder="👤 Nama Customer" autocomplete="off">
            <input type="text" id="customerPhone" placeholder="📱 Nomor HP" autocomplete="off">
            <select id="paymentMethod">
                <option value="cash">💵 Cash</option>
                <option value="qris">📱 QRIS</option>
                <option value="debit">💳 Debit Card</option>
                <option value="credit">💳 Credit Card</option>
            </select>
            <button class="btn-checkout" id="checkoutBtn" onclick="checkoutPOS()">
                💳 Checkout
            </button>
        </div>
    </div>
</div>

<!-- ===== TOAST ===== -->
<div class="toast" id="toast">
    <span class="emoji">✅</span>
    <span id="toastMessage">Item ditambahkan!</span>
</div>

<!-- ===== HIDDEN FORM ===== -->
<form id="checkoutForm" method="POST" action="<?php echo e(route('pos.checkout')); ?>">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="customer_name" id="formCustomerName">
    <input type="hidden" name="customer_phone" id="formCustomerPhone">
    <input type="hidden" name="payment_method" id="formPaymentMethod">
    <input type="hidden" name="cart" id="formCart">
</form>

<!-- ============================================================ -->
<!-- ===== JAVASCRIPT ===== -->
<script>
(function() {
    'use strict';

    // ===== STATE =====
    let cart = [];
    let isSidebarOpen = true;
    let toastTimer = null;

    // ===== DOM REFS =====
    const cartItems = document.getElementById('cartItems');
    const cartCount = document.getElementById('cartCount');
    const subtotalEl = document.getElementById('subtotal');
    const taxEl = document.getElementById('tax');
    const totalEl = document.getElementById('total');
    const totalItemsHeader = document.getElementById('totalItemsHeader');
    const taxToggle = document.getElementById('taxToggle');
    const taxLabel = document.getElementById('taxLabel');
    const sidebarCart = document.getElementById('sidebarCart');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const checkoutBtn = document.getElementById('checkoutBtn');

    // ===== TOAST =====
    function showToast(message, emoji = '✅') {
        const toast = document.getElementById('toast');
        document.getElementById('toastMessage').textContent = message;
        toast.querySelector('.emoji').textContent = emoji;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2500);
    }

    // ===== SIDEBAR TOGGLE =====
    window.toggleSidebar = function() {
        isSidebarOpen = !isSidebarOpen;
        
        if (isSidebarOpen) {
            sidebarCart.classList.remove('collapsed');
            sidebarToggle.textContent = '◀';
            // Force reflow untuk animasi
            void sidebarCart.offsetWidth;
        } else {
            sidebarCart.classList.add('collapsed');
            sidebarToggle.textContent = '▶';
        }
    };

    // ===== CART FUNCTIONS =====
    window.addToCart = function(id, nama, harga) {
        const existing = cart.find(item => item.id == id);
        if (existing) {
            existing.qty++;
            showToast(`${nama} +1`, '🔄');
        } else {
            cart.push({ id, nama, harga, qty: 1 });
            showToast(`${nama} ditambahkan!`, '✅');
        }
        renderCart();
        updateProductBadge(id, true);
    };

    window.increase = function(id) {
        const item = cart.find(i => i.id == id);
        if (item) { 
            item.qty++; 
            renderCart();
            showToast(`${item.nama} +1`, '🔄');
        }
    };

    window.decrease = function(id) {
        const item = cart.find(i => i.id == id);
        if (item) {
            item.qty--;
            if (item.qty <= 0) {
                const nama = item.nama;
                cart = cart.filter(i => i.id != id);
                updateProductBadge(id, false);
                showToast(`${nama} dihapus`, '🗑️');
            } else {
                showToast(`${item.nama} -1`, '🔄');
            }
            renderCart();
        }
    };

    window.clearCart = function() {
        if (cart.length === 0) {
            showToast('Keranjang sudah kosong', 'ℹ️');
            return;
        }
        if (!confirm('Kosongkan semua item di keranjang?')) return;
        const ids = cart.map(i => i.id);
        cart = [];
        ids.forEach(id => updateProductBadge(id, false));
        renderCart();
        showToast('Keranjang dikosongkan', '🗑️');
    };

    function updateProductBadge(id, added) {
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            if (card.dataset.id == id) {
                const btn = card.querySelector('.btn-add');
                if (added) {
                    btn.textContent = '✅ Di Keranjang';
                    btn.style.background = '#00B894';
                    btn.style.opacity = '0.8';
                } else {
                    btn.textContent = '🛒 Tambah';
                    btn.style.background = '';
                    btn.style.opacity = '1';
                }
            }
        });
    }

    function renderCart() {
        // Items
        let html = '';
        let subtotal = 0;

        if (cart.length === 0) {
            html = `
                <div class="cart-empty">
                    <span class="emoji">🛒</span>
                    <p>Belum ada item</p>
                    <p style="font-size:0.8rem; color:#C0D0E0;">Klik produk untuk menambah</p>
                </div>
            `;
        } else {
            cart.forEach(item => {
                subtotal += item.harga * item.qty;
                html += `
                    <div class="cart-item">
                        <div class="top-row">
                            <span class="item-name">${item.nama}</span>
                            <span class="item-price">Rp ${item.harga.toLocaleString()}</span>
                        </div>
                        <div class="bottom-row">
                            <div class="qty-control">
                                <button class="btn-minus" onclick="decrease('${item.id}')">−</button>
                                <span class="qty-num">${item.qty}</span>
                                <button class="btn-plus" onclick="increase('${item.id}')">+</button>
                            </div>
                            <span class="item-total">Rp ${(item.harga * item.qty).toLocaleString()}</span>
                        </div>
                    </div>
                `;
            });
        }

        cartItems.innerHTML = html;
        cartCount.textContent = cart.length;
        totalItemsHeader.textContent = `🛒 ${cart.length} item`;

        // Summary
        const taxEnabled = taxToggle.checked;
        const tax = taxEnabled ? subtotal * 0.11 : 0;
        const total = subtotal + tax;

        subtotalEl.textContent = 'Rp ' + subtotal.toLocaleString();
        taxEl.textContent = 'Rp ' + tax.toLocaleString();
        totalEl.textContent = 'Rp ' + total.toLocaleString();

        // Checkout button
        checkoutBtn.disabled = cart.length === 0;
        if (cart.length === 0) {
            checkoutBtn.textContent = '💳 Keranjang Kosong';
        } else {
            checkoutBtn.textContent = `💳 Checkout (${cart.length} item)`;
        }
    }

    // ===== TAX TOGGLE =====
    taxToggle.addEventListener('change', function() {
        if (this.checked) {
            taxLabel.textContent = 'ON';
            taxLabel.className = 'label on';
        } else {
            taxLabel.textContent = 'OFF';
            taxLabel.className = 'label off';
        }
        renderCart();
    });

    // ===== CHECKOUT =====
    window.checkoutPOS = function() {
        if (cart.length === 0) {
            showToast('Keranjang masih kosong!', '⚠️');
            return;
        }

        const name = document.getElementById('customerName').value.trim();
        const phone = document.getElementById('customerPhone').value.trim();

        if (!name || !phone) {
            showToast('Isi nama & nomor HP customer!', '⚠️');
            if (!name) document.getElementById('customerName').focus();
            else document.getElementById('customerPhone').focus();
            return;
        }

        document.getElementById('formCustomerName').value = name;
        document.getElementById('formCustomerPhone').value = phone;
        document.getElementById('formPaymentMethod').value = document.getElementById('paymentMethod').value;
        document.getElementById('formCart').value = JSON.stringify(cart);

        document.getElementById('checkoutForm').submit();
    };

    // ===== SEARCH =====
    document.getElementById('searchProduct').addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.product-card');
        let visible = 0;

        cards.forEach(card => {
            const name = card.querySelector('.product-name').textContent.toLowerCase();
            const match = name.includes(query);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        document.getElementById('emptyProduct').style.display = visible === 0 ? 'block' : 'none';
    });

    // ===== CATEGORY FILTERS =====
    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const category = this.dataset.category;
            const cards = document.querySelectorAll('.product-card');
            const searchQuery = document.getElementById('searchProduct').value.toLowerCase().trim();
            let visible = 0;

            cards.forEach(card => {
                const name = card.querySelector('.product-name').textContent.toLowerCase();
                const matchesSearch = !searchQuery || name.includes(searchQuery);

                let matchesCategory = false;
                if (category === 'all') {
                    matchesCategory = true;
                } else if (category === 'best') {
                    matchesCategory = card.dataset.best == 1;
                } else {
                    matchesCategory = card.dataset.category === category;
                }

                const show = matchesCategory && matchesSearch;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            document.getElementById('emptyProduct').style.display = visible === 0 ? 'block' : 'none';
        });
    });

    // ===== KEYBOARD SHORTCUTS =====
    document.addEventListener('keydown', function(e) {
        // ESC to clear search
        if (e.key === 'Escape' && document.activeElement?.id === 'searchProduct') {
            document.getElementById('searchProduct').value = '';
            document.getElementById('searchProduct').dispatchEvent(new Event('input'));
        }
        // Enter to navigate customer form
        if (e.key === 'Enter') {
            if (document.activeElement?.id === 'customerName') {
                document.getElementById('customerPhone').focus();
            } else if (document.activeElement?.id === 'customerPhone') {
                document.getElementById('paymentMethod').focus();
            } else if (document.activeElement?.id === 'paymentMethod') {
                checkoutPOS();
            }
        }
    });

    // ===== INIT =====
    renderCart();

    // ===== AUTO HIDE TOAST =====
    setInterval(() => {
        const toast = document.getElementById('toast');
        if (toast.classList.contains('show')) {
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
    }, 5000);

})();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/pos/index.blade.php ENDPATH**/ ?>