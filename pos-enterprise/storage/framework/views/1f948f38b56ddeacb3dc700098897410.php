

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --primary: #F59E0B;
        --primary-light: #FBBF24;
        --primary-lighter: #FCD34D;
        --primary-lightest: #FEF3C7;
        --primary-dark: #D97706;
        --success: #10B981;
        --danger: #EF4444;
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

    .cart-page {
        padding: 100px 0 60px;
        background: var(--bg-main);
        min-height: 100vh;
    }

    /* ===== HEADER ===== */
    .cart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 28px;
    }
    .cart-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .cart-header h1 span {
        background: var(--primary);
        color: white;
        font-size: 0.8rem;
        padding: 2px 14px;
        border-radius: 20px;
        font-weight: 600;
    }

    /* ===== CART ITEM ===== */
    .cart-item {
        background: white;
        border-radius: var(--radius-lg);
        padding: 20px 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid #FEF3C7;
        transition: var(--transition);
    }
    .cart-item:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }
    .cart-item .item-main {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .cart-item .item-product {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .cart-item .item-product .icon {
        width: 72px;
        height: 72px;
        border-radius: var(--radius-md);
        background: linear-gradient(135deg, #FEF3C7, #FDE68A);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        flex-shrink: 0;
    }
    .cart-item .item-product .info h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .cart-item .item-product .info .price {
        font-size: 0.85rem;
        color: var(--text-muted);
    }
    .cart-item .item-product .info .price span {
        font-weight: 600;
        color: var(--text-primary);
    }
    .cart-item .item-subtotal {
        text-align: right;
    }
    .cart-item .item-subtotal .label {
        font-size: 0.7rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .cart-item .item-subtotal .amount {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary-dark);
    }
    .cart-item .item-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #FEF3C7;
    }
    .cart-item .item-actions .qty-control {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .cart-item .item-actions .qty-control .btn-qty {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-sm);
        border: 2px solid #FEF3C7;
        background: white;
        font-size: 1.2rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition);
        color: var(--text-primary);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cart-item .item-actions .qty-control .btn-qty:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: var(--primary-lightest);
    }
    .cart-item .item-actions .qty-control .btn-qty.minus:hover {
        border-color: var(--danger);
        color: var(--danger);
        background: #FEE2E2;
    }
    .cart-item .item-actions .qty-control .qty-number {
        width: 44px;
        height: 40px;
        border-radius: var(--radius-sm);
        background: #FFFBEB;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--text-primary);
    }
    .cart-item .item-actions .btn-remove {
        width: 40px;
        height: 40px;
        border-radius: var(--radius-sm);
        border: none;
        background: #FEE2E2;
        color: var(--danger);
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    .cart-item .item-actions .btn-remove:hover {
        background: var(--danger);
        color: white;
        transform: scale(1.05);
    }

    /* ===== SUMMARY ===== */
    .summary-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 28px;
        box-shadow: var(--shadow-md);
        border: 1px solid #FEF3C7;
        position: sticky;
        top: 100px;
    }
    .summary-card h2 {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid #FEF3C7;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .summary-card .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 0.95rem;
        color: var(--text-secondary);
    }
    .summary-card .summary-row .value {
        font-weight: 600;
        color: var(--text-primary);
    }
    .summary-card .summary-row.total {
        padding-top: 16px;
        margin-top: 8px;
        border-top: 2px solid #FEF3C7;
        font-size: 1.3rem;
    }
    .summary-card .summary-row.total .label {
        font-weight: 700;
        color: var(--text-primary);
    }
    .summary-card .summary-row.total .value {
        font-weight: 800;
        color: var(--primary-dark);
        font-size: 1.5rem;
    }
    .summary-card .btn-checkout {
        display: block;
        width: 100%;
        margin-top: 20px;
        padding: 14px;
        background: var(--primary);
        color: var(--dark);
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 700;
        font-size: 1.05rem;
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
        text-decoration: none;
    }
    .summary-card .btn-checkout:hover {
        background: var(--primary-dark);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
    }
    .summary-card .btn-checkout:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        border: 1px solid #FEF3C7;
    }
    .empty-state .emoji {
        font-size: 4rem;
        display: block;
        margin-bottom: 16px;
    }
    .empty-state h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 8px;
    }
    .empty-state p {
        color: var(--text-muted);
        margin-bottom: 24px;
    }
    .empty-state .btn-menu {
        display: inline-block;
        padding: 12px 36px;
        background: var(--primary);
        color: var(--dark);
        border-radius: var(--radius-sm);
        font-weight: 700;
        text-decoration: none;
        transition: var(--transition);
    }
    .empty-state .btn-menu:hover {
        background: var(--primary-dark);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 4px 20px rgba(245, 158, 11, 0.3);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .cart-page { padding: 80px 0 40px; }
        .cart-header h1 { font-size: 2rem; }
    }
    @media (max-width: 768px) {
        .cart-page { padding: 70px 0 30px; }
        .cart-header { flex-direction: column; align-items: stretch; }
        .cart-header h1 { font-size: 1.6rem; }
        .cart-item { padding: 16px; }
        .cart-item .item-main { flex-direction: column; align-items: stretch; }
        .cart-item .item-product .icon { width: 56px; height: 56px; font-size: 2rem; }
        .cart-item .item-product .info h3 { font-size: 1rem; }
        .cart-item .item-subtotal { text-align: left; }
        .cart-item .item-subtotal .amount { font-size: 1.2rem; }
        .cart-item .item-actions { flex-wrap: wrap; gap: 10px; }
        .summary-card { position: relative; top: 0; }
        .summary-card h2 { font-size: 1.2rem; }
        .summary-card .summary-row.total { font-size: 1.1rem; }
        .summary-card .summary-row.total .value { font-size: 1.2rem; }
    }
    @media (max-width: 480px) {
        .cart-header h1 { font-size: 1.3rem; }
        .cart-header h1 span { font-size: 0.65rem; padding: 2px 10px; }
        .cart-item .item-product { gap: 10px; }
        .cart-item .item-product .icon { width: 48px; height: 48px; font-size: 1.6rem; }
        .cart-item .item-actions .qty-control .btn-qty { width: 34px; height: 34px; font-size: 1rem; }
        .cart-item .item-actions .qty-control .qty-number { width: 36px; height: 34px; font-size: 0.9rem; }
        .summary-card { padding: 20px; }
        .summary-card .btn-checkout { padding: 12px; font-size: 0.95rem; }
        .empty-state .emoji { font-size: 3rem; }
        .empty-state h2 { font-size: 1.3rem; }
    }

    /* ===== TOAST ===== */
    .toast-custom {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #1F2937;
        color: white;
        padding: 12px 24px;
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 0.9rem;
        box-shadow: 0 8px 40px rgba(0,0,0,0.3);
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.4s ease;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .toast-custom.show {
        transform: translateY(0);
        opacity: 1;
    }
    .toast-custom .emoji { font-size: 1.2rem; }
</style>

<div class="cart-page">
    <div class="max-w-7xl mx-auto px-4">

        <!-- ===== HEADER ===== -->
        <div class="cart-header">
            <h1>
                🛒 Keranjang Saya
                <span><?php echo e($cart && $cart->items ? $cart->items->count() : 0); ?></span>
            </h1>
            <div class="text-sm text-slate-500">
                <i class="fa-regular fa-circle-check text-primary"></i>
                Belanja aman dan nyaman
            </div>
        </div>

        <?php if($cart && $cart->items && $cart->items->count()): ?>

        <?php
            $subtotal = 0;
        ?>

        <div class="grid lg:grid-cols-3 gap-6">
            
            <!-- ===== ITEMS ===== -->
            <div class="lg:col-span-2 space-y-4">
                <?php $__currentLoopData = $cart->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $subtotal += $item->subtotal;
                ?>
                
                <div class="cart-item">
                    <div class="item-main">
                        <div class="item-product">
                            <div class="icon">🍔</div>
                            <div class="info">
                                <h3><?php echo e($item->product->nama_produk); ?></h3>
                                <div class="price">
                                    Harga: <span>Rp <?php echo e(number_format($item->price, 0, ',', '.')); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="item-subtotal">
                            <div class="label">Subtotal</div>
                            <div class="amount">Rp <?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></div>
                        </div>
                    </div>

                    <div class="item-actions">
                        <div class="qty-control">
                            <form action="<?php echo e(route('cart.decrease', $item->id)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn-qty minus">−</button>
                            </form>
                            <div class="qty-number"><?php echo e($item->qty); ?></div>
                            <form action="<?php echo e(route('cart.increase', $item->id)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn-qty plus">+</button>
                            </form>
                        </div>
                        <form action="<?php echo e(route('cart.remove', $item->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-remove" onclick="return confirm('Hapus item ini dari keranjang?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- ===== SUMMARY ===== -->
            <div>
                <?php
                    $tax = $subtotal * 0.11;
                    $total = $subtotal + $tax;
                ?>

                <div class="summary-card">
                    <h2>💳 Ringkasan</h2>
                    
                    <div class="summary-row">
                        <span class="label">Subtotal</span>
                        <span class="value">Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="label">Pajak (11%)</span>
                        <span class="value">Rp <?php echo e(number_format($tax, 0, ',', '.')); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span class="label">Total</span>
                        <span class="value">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></span>
                    </div>

                    <a href="<?php echo e(route('checkout.index')); ?>" class="btn-checkout">
                        🚀 Checkout
                    </a>
                    <div style="text-align:center; margin-top:10px; font-size:0.7rem; color:var(--text-muted);">
                        <i class="fa-solid fa-lock"></i> Transaksi aman & terpercaya
                    </div>
                </div>
            </div>

        </div>

        <?php else: ?>

        <!-- ===== EMPTY STATE ===== -->
        <div class="empty-state">
            <span class="emoji">🛒</span>
            <h2>Keranjang Masih Kosong</h2>
            <p>Yuk pilih burger favoritmu dulu!</p>
            <a href="<?php echo e(route('user.dashboard')); ?>#menu" class="btn-menu">
                🍔 Lihat Menu
            </a>
        </div>

        <?php endif; ?>

    </div>
</div>

<!-- ===== TOAST ===== -->
<div class="toast-custom" id="toast">
    <span class="emoji">✅</span>
    <span id="toastMessage">Berhasil!</span>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ===== TOAST =====
    let toastTimer = null;

    function showToast(message, emoji = '✅') {
        const toast = document.getElementById('toast');
        document.getElementById('toastMessage').textContent = message;
        toast.querySelector('.emoji').textContent = emoji;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2500);
    }

    // ===== QUANTITY BUTTONS =====
    document.querySelectorAll('.btn-qty').forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Show loading feedback
            const form = this.closest('form');
            if (form) {
                // Optional: add loading state
            }
        });
    });

    // ===== DELETE CONFIRMATION =====
    document.querySelectorAll('.btn-remove').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Hapus item ini dari keranjang?')) {
                e.preventDefault();
            }
        });
    });

    console.log('🛒 Cart page loaded!');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user-app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/cart/index.blade.php ENDPATH**/ ?>