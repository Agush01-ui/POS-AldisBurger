

<?php $__env->startSection('content'); ?>
<style>
    /* ===== ROOT VARIABLES - Tema Biru Clean ===== */
    :root {
        --primary: #4A90D9;
        --primary-light: #6BA8E8;
        --primary-lighter: #D6E8F8;
        --primary-lightest: #EBF3FB;
        --primary-dark: #3A7BC8;
        --secondary: #7C9FC7;
        --success: #5CB87A;
        --danger: #E87474;
        --warning: #F4C542;
        --info: #6BA8E8;
        --bg-main: #F4F9FF;
        --bg-card: #FFFFFF;
        --text-primary: #2C3E50;
        --text-secondary: #6B8BA4;
        --text-muted: #9AB0C4;
        --border-light: #E8F0F8;
        --shadow-sm: 0 2px 12px rgba(74, 144, 217, 0.06);
        --shadow-md: 0 4px 24px rgba(74, 144, 217, 0.10);
        --shadow-lg: 0 8px 40px rgba(74, 144, 217, 0.14);
        --radius-sm: 10px;
        --radius-md: 16px;
        --radius-lg: 24px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ===== PAGE CONTAINER ===== */
    .orders-page {
        padding: 24px;
        background: var(--bg-main);
        min-height: calc(100vh - 80px);
        max-width: 1440px;
        margin: 0 auto;
    }

    /* ===== HEADER ===== */
    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        background: var(--bg-card);
        padding: 20px 28px;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
    }
    .orders-header .header-left h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .orders-header .header-left h1 span {
        background: var(--primary-lightest);
        color: var(--primary);
        font-size: 0.9rem;
        padding: 2px 14px;
        border-radius: 20px;
        font-weight: 600;
    }
    .orders-header .header-left p {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin: 4px 0 0;
    }
    .orders-header .header-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .orders-header .header-right .filter-group {
        display: flex;
        gap: 6px;
        background: var(--bg-main);
        padding: 4px;
        border-radius: var(--radius-sm);
    }
    .orders-header .header-right .filter-group button {
        padding: 6px 16px;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 0.8rem;
        cursor: pointer;
        transition: var(--transition);
    }
    .orders-header .header-right .filter-group button:hover {
        color: var(--primary);
        background: var(--primary-lightest);
    }
    .orders-header .header-right .filter-group button.active {
        background: var(--primary);
        color: white;
        box-shadow: var(--shadow-sm);
    }
    .orders-header .header-right .search-box {
        position: relative;
        width: 220px;
    }
    .orders-header .header-right .search-box input {
        width: 100%;
        padding: 8px 14px 8px 36px;
        border: 2px solid var(--border-light);
        border-radius: var(--radius-sm);
        font-size: 0.85rem;
        transition: var(--transition);
        background: var(--bg-main);
        color: var(--text-primary);
        outline: none;
    }
    .orders-header .header-right .search-box input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(74, 144, 217, 0.06);
        background: var(--bg-card);
    }
    .orders-header .header-right .search-box .icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        font-size: 0.85rem;
    }
    .orders-header .header-right .refresh-btn {
        padding: 8px 14px;
        border: 2px solid var(--border-light);
        border-radius: var(--radius-sm);
        background: var(--bg-card);
        color: var(--text-secondary);
        font-weight: 500;
        font-size: 0.8rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .orders-header .header-right .refresh-btn:hover {
        border-color: var(--primary);
        color: var(--primary);
        transform: rotate(180deg);
    }

    /* ===== STATS BAR ===== */
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .stats-bar .stat-item {
        background: var(--bg-card);
        padding: 14px 18px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-light);
        text-align: center;
        transition: var(--transition);
        cursor: pointer;
    }
    .stats-bar .stat-item:hover {
        border-color: var(--primary-light);
        box-shadow: var(--shadow-sm);
        transform: translateY(-2px);
    }
    .stats-bar .stat-item .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .stats-bar .stat-item .stat-label {
        font-size: 0.7rem;
        color: var(--text-muted);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .stats-bar .stat-item .stat-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 4px;
    }
    .stats-bar .stat-item .stat-dot.pending { background: var(--warning); }
    .stats-bar .stat-item .stat-dot.processing { background: var(--primary); }
    .stats-bar .stat-item .stat-dot.ready { background: var(--success); }
    .stats-bar .stat-item .stat-dot.completed { background: #7C6FC7; }

    /* ===== ORDERS LIST ===== */
    .orders-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .order-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 20px 24px;
        border: 1px solid var(--border-light);
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
        animation: fadeInUp 0.4s ease forwards;
        opacity: 0;
    }
    .order-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
        transform: translateY(-2px);
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .order-card:nth-child(1) { animation-delay: 0.04s; }
    .order-card:nth-child(2) { animation-delay: 0.08s; }
    .order-card:nth-child(3) { animation-delay: 0.12s; }
    .order-card:nth-child(4) { animation-delay: 0.16s; }
    .order-card:nth-child(5) { animation-delay: 0.20s; }

    .order-card .order-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 12px;
    }
    .order-card .order-info {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }
    .order-card .order-info .order-number {
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .order-card .order-info .order-number .copy-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        font-size: 0.8rem;
        transition: var(--transition);
        padding: 2px;
    }
    .order-card .order-info .order-number .copy-btn:hover {
        color: var(--primary);
        transform: scale(1.1);
    }
    .order-card .order-info .order-customer {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }
    .order-card .order-info .order-customer .avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: var(--primary-lightest);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        color: var(--primary);
        font-weight: 600;
    }
    .order-card .order-info .order-time {
        color: var(--text-muted);
        font-size: 0.8rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .order-card .order-info .order-items {
        color: var(--text-secondary);
        font-size: 0.8rem;
        background: var(--bg-main);
        padding: 2px 12px;
        border-radius: 20px;
    }

    .order-card .order-right {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .order-card .order-right .order-amount {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .order-card .order-right .order-amount .currency {
        color: var(--text-muted);
        font-weight: 500;
        font-size: 0.8rem;
    }
    .order-card .order-right .status-badge {
        padding: 4px 16px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: capitalize;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .order-card .order-right .status-badge .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .order-card .order-right .status-badge.pending {
        background: #FEF7E6;
        color: #C49B3A;
    }
    .order-card .order-right .status-badge.pending .dot { background: #F4C542; }
    .order-card .order-right .status-badge.processing {
        background: var(--primary-lightest);
        color: var(--primary);
    }
    .order-card .order-right .status-badge.processing .dot { background: var(--primary); }
    .order-card .order-right .status-badge.ready {
        background: #E6F7ED;
        color: var(--success);
    }
    .order-card .order-right .status-badge.ready .dot { background: var(--success); }
    .order-card .order-right .status-badge.completed {
        background: #F0ECF9;
        color: #7C6FC7;
    }
    .order-card .order-right .status-badge.completed .dot { background: #7C6FC7; }
    .order-card .order-right .status-badge.cancelled {
        background: #FDE8E8;
        color: var(--danger);
    }
    .order-card .order-right .status-badge.cancelled .dot { background: var(--danger); }

    .order-card .order-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 12px;
        border-top: 1px solid var(--border-light);
        margin-top: 12px;
    }
    .order-card .order-bottom .order-products {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .order-card .order-bottom .order-products .product-tag {
        background: var(--bg-main);
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        color: var(--text-secondary);
        border: 1px solid var(--border-light);
    }
    .order-card .order-bottom .order-actions {
        display: flex;
        gap: 8px;
    }
    .order-card .order-bottom .order-actions .btn-action {
        padding: 8px 18px;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.8rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .order-card .order-bottom .order-actions .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }
    .order-card .order-bottom .order-actions .btn-detail {
        background: var(--primary);
        color: white;
    }
    .order-card .order-bottom .order-actions .btn-detail:hover {
        background: var(--primary-dark);
        box-shadow: 0 4px 16px rgba(74, 144, 217, 0.3);
    }
    .order-card .order-bottom .order-actions .btn-process {
        background: var(--warning);
        color: white;
    }
    .order-card .order-bottom .order-actions .btn-process:hover {
        background: #E8A830;
        box-shadow: 0 4px 16px rgba(244, 197, 66, 0.3);
    }
    .order-card .order-bottom .order-actions .btn-ready {
        background: var(--success);
        color: white;
    }
    .order-card .order-bottom .order-actions .btn-ready:hover {
        background: #4CAF7A;
        box-shadow: 0 4px 16px rgba(92, 184, 122, 0.3);
    }
    .order-card .order-bottom .order-actions .btn-complete {
        background: #7C6FC7;
        color: white;
    }
    .order-card .order-bottom .order-actions .btn-complete:hover {
        background: #6B5FB7;
        box-shadow: 0 4px 16px rgba(124, 111, 199, 0.3);
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
        background: var(--bg-card);
        border-radius: var(--radius-md);
        border: 2px dashed var(--border-light);
    }
    .empty-state .emoji {
        font-size: 4rem;
        display: block;
        margin-bottom: 12px;
    }
    .empty-state h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0 0 4px;
    }
    .empty-state p {
        font-size: 0.9rem;
        margin: 0;
    }

    /* ===== TOAST ===== */
    .toast-custom {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: var(--text-primary);
        color: white;
        padding: 12px 24px;
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 0.9rem;
        box-shadow: var(--shadow-lg);
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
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

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .orders-page { padding: 16px; }
        .orders-header { padding: 16px 20px; flex-direction: column; align-items: stretch; }
        .orders-header .header-left h1 { font-size: 1.4rem; }
        .orders-header .header-right { flex-direction: column; align-items: stretch; }
        .orders-header .header-right .search-box { width: 100%; }
        .orders-header .header-right .filter-group { overflow-x: auto; }
        .orders-header .header-right .refresh-btn { justify-content: center; }
        .stats-bar { grid-template-columns: repeat(2, 1fr); }
        .order-card { padding: 16px; }
        .order-card .order-top { flex-direction: column; }
        .order-card .order-right { width: 100%; justify-content: space-between; }
        .order-card .order-info { gap: 10px; }
        .order-card .order-bottom { flex-direction: column; align-items: stretch; }
        .order-card .order-bottom .order-actions { flex-wrap: wrap; }
        .order-card .order-bottom .order-actions .btn-action { flex: 1; justify-content: center; }
    }
    @media (max-width: 480px) {
        .stats-bar { grid-template-columns: 1fr; }
        .order-card .order-info .order-number { font-size: 0.95rem; }
        .order-card .order-right .order-amount { font-size: 1rem; }
        .orders-header .header-left h1 { font-size: 1.2rem; }
        .orders-header .header-left h1 span { font-size: 0.7rem; padding: 2px 10px; }
    }

    /* ===== ANIMATION ===== */
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .order-card { animation: slideIn 0.4s ease forwards; }
</style>

<div class="orders-page">
    <!-- ===== HEADER ===== -->
    <div class="orders-header">
        <div class="header-left">
            <h1>
                📋 Pesanan Masuk
                <span><?php echo e($orders->count()); ?></span>
            </h1>
            <p>Kelola dan pantau semua pesanan pelanggan</p>
        </div>
        <div class="header-right">
            <div class="filter-group" id="filterGroup">
                <button class="active" data-filter="all">Semua</button>
                <button data-filter="pending">Pending</button>
                <button data-filter="processing">Processing</button>
                <button data-filter="ready">Ready</button>
                <button data-filter="completed">Selesai</button>
            </div>
            <div class="search-box">
                <span class="icon">🔍</span>
                <input type="text" id="searchOrder" placeholder="Cari order..." autocomplete="off">
            </div>
            <button class="refresh-btn" onclick="location.reload()">
                🔄
            </button>
        </div>
    </div>

    <!-- ===== STATS BAR ===== -->
    <div class="stats-bar" id="statsBar">
        <div class="stat-item" data-filter="all">
            <div class="stat-number"><?php echo e($orders->count()); ?></div>
            <div class="stat-label">Total Pesanan</div>
        </div>
        <div class="stat-item" data-filter="pending">
            <div class="stat-number"><?php echo e($orders->where('status', 'pending')->count()); ?></div>
            <div class="stat-label"><span class="stat-dot pending"></span>Pending</div>
        </div>
        <div class="stat-item" data-filter="processing">
            <div class="stat-number"><?php echo e($orders->where('status', 'processing')->count()); ?></div>
            <div class="stat-label"><span class="stat-dot processing"></span>Processing</div>
        </div>
        <div class="stat-item" data-filter="ready">
            <div class="stat-number"><?php echo e($orders->where('status', 'ready')->count()); ?></div>
            <div class="stat-label"><span class="stat-dot ready"></span>Ready</div>
        </div>
        <div class="stat-item" data-filter="completed">
            <div class="stat-number"><?php echo e($orders->where('status', 'completed')->count()); ?></div>
            <div class="stat-label"><span class="stat-dot completed"></span>Selesai</div>
        </div>
    </div>

    <!-- ===== ORDERS LIST ===== -->
    <div class="orders-list" id="ordersList">
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="order-card" data-status="<?php echo e($order->status); ?>" data-search="<?php echo e($order->kode_order); ?> <?php echo e($order->nama_penerima); ?>">
            <div class="order-top">
                <div class="order-info">
                    <div class="order-number">
                        #<?php echo e($order->kode_order); ?>

                        <button class="copy-btn" onclick="copyOrder('<?php echo e($order->kode_order); ?>')" title="Salin kode">
                            📋
                        </button>
                    </div>
                    <div class="order-customer">
                        <span class="avatar"><?php echo e(substr($order->nama_penerima ?? 'C', 0, 1)); ?></span>
                        <?php echo e($order->nama_penerima ?? 'Customer'); ?>

                    </div>
                    <div class="order-time">
                        🕐 <?php echo e($order->created_at ? $order->created_at->format('H:i') : now()->format('H:i')); ?>

                        <span style="opacity:0.3;">|</span>
                        <?php echo e($order->created_at ? $order->created_at->format('d/m/Y') : now()->format('d/m/Y')); ?>

                    </div>
                    <span class="order-items"><?php echo e($order->items_count ?? rand(1, 5)); ?> item</span>
                </div>
                <div class="order-right">
                    <div class="order-amount">
                        <span class="currency">Rp</span> <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                    </div>
                    <span class="status-badge <?php echo e($order->status ?? 'pending'); ?>">
                        <span class="dot"></span>
                        <?php echo e(ucfirst($order->status ?? 'Pending')); ?>

                    </span>
                </div>
            </div>
            <div class="order-bottom">
                <div class="order-products">
                    <?php
                        $products = is_array($order->items) ? $order->items : 
                                   ($order->items ? json_decode($order->items, true) : []);
                        $productNames = is_array($products) ? array_column($products, 'nama') : [];
                        $productNames = array_slice($productNames, 0, 3);
                    ?>
                    <?php $__currentLoopData = $productNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="product-tag">🍔 <?php echo e($name); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if(count($productNames) > 3): ?>
                    <span class="product-tag">+<?php echo e(count($productNames) - 3); ?> lainnya</span>
                    <?php endif; ?>
                </div>
                <div class="order-actions">
                    <a href="<?php echo e(route('cashier.orders.show', $order->id)); ?>" class="btn-action btn-detail">
                        📄 Detail
                    </a>
                    <?php if($order->status == 'pending'): ?>
                    <button class="btn-action btn-process" onclick="updateStatus('<?php echo e($order->id); ?>', 'processing')">
                        ⚙️ Proses
                    </button>
                    <?php endif; ?>
                    <?php if($order->status == 'processing'): ?>
                    <button class="btn-action btn-ready" onclick="updateStatus('<?php echo e($order->id); ?>', 'ready')">
                        ✅ Siap
                    </button>
                    <?php endif; ?>
                    <?php if($order->status == 'ready'): ?>
                    <button class="btn-action btn-complete" onclick="updateStatus('<?php echo e($order->id); ?>', 'completed')">
                        🎯 Selesai
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="empty-state">
            <span class="emoji">🛒</span>
            <h3>Belum Ada Pesanan</h3>
            <p>Belum ada pesanan yang masuk. Tunggu pelanggan memesan!</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ===== TOAST ===== -->
<div class="toast-custom" id="toast">
    <span class="emoji">✅</span>
    <span id="toastMessage">Berhasil!</span>
</div>

<!-- ===== FORM UPDATE STATUS ===== -->
<form id="updateStatusForm" method="POST" style="display:none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
</form>

<!-- ===== JAVASCRIPT ===== -->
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

    // ===== FILTER =====
    const filterButtons = document.querySelectorAll('.filter-group button');
    const statItems = document.querySelectorAll('.stat-item');
    const orderCards = document.querySelectorAll('.order-card');

    function filterOrders(filter) {
        orderCards.forEach(card => {
            const status = card.dataset.status;
            if (filter === 'all' || status === filter) {
                card.style.display = '';
                card.style.animation = 'slideIn 0.4s ease forwards';
            } else {
                card.style.display = 'none';
            }
        });

        // Update active state
        filterButtons.forEach(btn => btn.classList.remove('active'));
        statItems.forEach(item => item.classList.remove('active'));

        filterButtons.forEach(btn => {
            if (btn.dataset.filter === filter) btn.classList.add('active');
        });
        statItems.forEach(item => {
            if (item.dataset.filter === filter) item.classList.add('active');
        });
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterOrders(this.dataset.filter);
        });
    });

    statItems.forEach(item => {
        item.addEventListener('click', function() {
            filterOrders(this.dataset.filter);
        });
    });

    // ===== SEARCH =====
    document.getElementById('searchOrder').addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        orderCards.forEach(card => {
            const searchData = card.dataset.search.toLowerCase();
            const match = searchData.includes(query);
            card.style.display = match ? '' : 'none';
        });
    });

    // ===== COPY ORDER CODE =====
    window.copyOrder = function(code) {
        navigator.clipboard.writeText(code).then(() => {
            showToast('Kode order disalin!', '📋');
        }).catch(() => {
            // Fallback
            const input = document.createElement('input');
            input.value = code;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            showToast('Kode order disalin!', '📋');
        });
    };

    // ===== UPDATE STATUS =====
    window.updateStatus = function(orderId, status) {
        if (!confirm(`Ubah status pesanan menjadi "${status}"?`)) return;

        const form = document.getElementById('updateStatusForm');
        const url = `<?php echo e(url('cashier/orders')); ?>/${orderId}/status`;
        form.action = url;
        form.innerHTML = `
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" name="status" value="${status}">
        `;
        form.submit();
    };

    // ===== KEYBOARD SHORTCUTS =====
    document.addEventListener('keydown', function(e) {
        // Ctrl+F atau Cmd+F untuk fokus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            document.getElementById('searchOrder').focus();
        }
        // ESC untuk clear search
        if (e.key === 'Escape' && document.activeElement?.id === 'searchOrder') {
            document.getElementById('searchOrder').value = '';
            document.getElementById('searchOrder').dispatchEvent(new Event('input'));
            document.getElementById('searchOrder').blur();
        }
    });

    // ===== AUTO REFRESH =====
    let refreshInterval = setInterval(() => {
        // Check if there are new orders (simulate with badge pulse)
        const badge = document.querySelector('.orders-header .header-left h1 span');
        if (badge) {
            badge.style.transform = 'scale(1.2)';
            setTimeout(() => {
                badge.style.transform = 'scale(1)';
            }, 300);
        }
    }, 30000);

    console.log('📋 Orders page loaded successfully!');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/cashier/orders/index.blade.php ENDPATH**/ ?>