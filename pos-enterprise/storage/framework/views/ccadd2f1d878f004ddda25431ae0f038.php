

<?php $__env->startSection('content'); ?>
<style>
    /* ===== ROOT VARIABLES - Tema Biru Muda Clean ===== */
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
        --shadow-xl: 0 12px 60px rgba(74, 144, 217, 0.18);
        --radius-sm: 10px;
        --radius-md: 16px;
        --radius-lg: 24px;
        --radius-xl: 32px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* ===== DASHBOARD CONTAINER ===== */
    .dashboard-container {
        padding: 24px;
        background: var(--bg-main);
        min-height: calc(100vh - 80px);
        max-width: 1440px;
        margin: 0 auto;
    }

    /* ===== HEADER ===== */
    .dashboard-header {
        background: linear-gradient(135deg, #4A90D9 0%, #6BA8E8 50%, #8BBEEF 100%);
        border-radius: var(--radius-lg);
        padding: 32px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }
    .dashboard-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
    }
    .dashboard-header::after {
        content: '';
        position: absolute;
        bottom: -60%;
        left: -5%;
        width: 500px;
        height: 500px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .dashboard-header .header-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .dashboard-header .header-left h1 {
        font-size: 2.2rem;
        font-weight: 700;
        color: white;
        letter-spacing: -0.3px;
        margin: 0;
    }
    .dashboard-header .header-left p {
        color: rgba(255,255,255,0.85);
        margin-top: 4px;
        font-size: 0.95rem;
        font-weight: 300;
    }
    .dashboard-header .header-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .dashboard-header .header-time {
        background: rgba(255,255,255,0.15);
        padding: 10px 20px;
        border-radius: var(--radius-sm);
        color: white;
        font-weight: 500;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.08);
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.9rem;
    }
    .dashboard-header .header-time .live-dot {
        width: 8px;
        height: 8px;
        background: #7CE4A0;
        border-radius: 50%;
        display: inline-block;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
    }

    /* ===== STATS GRID ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 20px 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }
    .stat-card .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    .stat-card .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        background: var(--primary-lightest);
        color: var(--primary);
    }
    .stat-card .stat-icon.green { background: #E6F7ED; color: var(--success); }
    .stat-card .stat-icon.yellow { background: #FEF7E6; color: var(--warning); }
    .stat-card .stat-icon.purple { background: #F0ECF9; color: #7C6FC7; }
    .stat-card .stat-icon.orange { background: #FFF0E6; color: #E89060; }
    .stat-card .stat-icon.pink { background: #FCE8EC; color: #E86A7C; }
    
    .stat-card .stat-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
        font-weight: 500;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    .stat-card .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-top: 2px;
        line-height: 1.2;
    }
    .stat-card .stat-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid var(--border-light);
    }
    .stat-card .stat-change {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .stat-card .stat-change.up { color: var(--success); background: #E6F7ED; }
    .stat-card .stat-change.down { color: var(--danger); background: #FDE8E8; }
    .stat-card .stat-change.neutral { color: var(--text-muted); background: #F0F4F8; }
    .stat-card .stat-change-label {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    .stat-card .stat-progress {
        margin-top: 10px;
        height: 3px;
        background: var(--border-light);
        border-radius: 4px;
        overflow: hidden;
    }
    .stat-card .stat-progress .bar {
        height: 100%;
        border-radius: 4px;
        transition: width 1.5s ease;
        width: 0%;
    }
    .stat-card .stat-progress .bar.blue { background: var(--primary); }
    .stat-card .stat-progress .bar.green { background: var(--success); }
    .stat-card .stat-progress .bar.yellow { background: var(--warning); }
    .stat-card .stat-progress .bar.purple { background: #7C6FC7; }

    /* ===== CHARTS SECTION ===== */
    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    .chart-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        transition: var(--transition);
    }
    .chart-card:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }
    .chart-card .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .chart-card .card-header h3 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
    }
    .chart-card .card-header .period-selector {
        display: flex;
        gap: 4px;
        background: var(--bg-main);
        padding: 3px;
        border-radius: var(--radius-sm);
    }
    .chart-card .card-header .period-selector button {
        padding: 4px 12px;
        border: none;
        border-radius: 6px;
        background: transparent;
        color: var(--text-secondary);
        font-size: 0.7rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }
    .chart-card .card-header .period-selector button:hover {
        color: var(--primary);
    }
    .chart-card .card-header .period-selector button.active {
        background: var(--primary);
        color: white;
        box-shadow: var(--shadow-sm);
    }
    .chart-container {
        height: 220px;
        position: relative;
    }
    .chart-container canvas {
        width: 100% !important;
        height: 100% !important;
    }

    /* ===== ORDERS LIST ===== */
    .orders-section {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        transition: var(--transition);
    }
    .orders-section:hover {
        box-shadow: var(--shadow-md);
        border-color: var(--primary-light);
    }
    .orders-section .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .orders-section .section-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }
    .orders-section .section-header .badge-new {
        background: var(--primary-lighter);
        color: var(--primary);
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .orders-section .section-header .view-all {
        color: var(--primary);
        font-weight: 500;
        text-decoration: none;
        font-size: 0.85rem;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .orders-section .section-header .view-all:hover {
        color: var(--primary-dark);
        gap: 8px;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        border-radius: var(--radius-sm);
        margin-bottom: 6px;
        background: var(--bg-main);
        border: 1px solid transparent;
        transition: var(--transition);
        cursor: pointer;
    }
    .order-item:hover {
        background: var(--primary-lightest);
        border-color: var(--primary-lighter);
        transform: translateX(4px);
    }
    .order-item .order-info {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .order-item .order-info .order-number {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.9rem;
    }
    .order-item .order-info .order-customer {
        color: var(--text-secondary);
        font-size: 0.85rem;
    }
    .order-item .order-info .order-time {
        color: var(--text-muted);
        font-size: 0.75rem;
    }
    .order-item .order-right {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .order-item .order-right .order-amount {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.95rem;
    }
    .order-item .order-right .status-badge {
        padding: 3px 14px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: capitalize;
    }
    .order-item .order-right .status-badge.pending {
        background: #FEF7E6;
        color: #C49B3A;
    }
    .order-item .order-right .status-badge.processing {
        background: var(--primary-lightest);
        color: var(--primary);
    }
    .order-item .order-right .status-badge.ready {
        background: #E6F7ED;
        color: var(--success);
    }
    .order-item .order-right .status-badge.completed {
        background: #F0ECF9;
        color: #7C6FC7;
    }
    .order-item .order-right .status-badge.cancelled {
        background: #FDE8E8;
        color: var(--danger);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .dashboard-container { padding: 16px; }
        .dashboard-header { padding: 24px; }
        .dashboard-header .header-left h1 { font-size: 1.6rem; }
        .dashboard-header .header-time { font-size: 0.75rem; padding: 8px 14px; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .stat-card { padding: 16px 18px; }
        .stat-card .stat-value { font-size: 1.5rem; }
        .order-item { flex-direction: column; align-items: flex-start; gap: 8px; }
        .order-item .order-right { width: 100%; justify-content: space-between; }
        .order-item .order-info { gap: 10px; }
        .chart-container { height: 180px; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
        .dashboard-header .header-left h1 { font-size: 1.3rem; }
        .dashboard-header .header-content { flex-direction: column; align-items: flex-start; }
        .dashboard-header .header-right { width: 100%; }
        .dashboard-header .header-time { width: 100%; justify-content: center; }
    }

    /* ===== ANIMATIONS ===== */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .stat-card {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
    }
    .stat-card:nth-child(1) { animation-delay: 0.04s; }
    .stat-card:nth-child(2) { animation-delay: 0.08s; }
    .stat-card:nth-child(3) { animation-delay: 0.12s; }
    .stat-card:nth-child(4) { animation-delay: 0.16s; }
    .stat-card:nth-child(5) { animation-delay: 0.20s; }
    .stat-card:nth-child(6) { animation-delay: 0.24s; }

    .chart-card, .orders-section {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
        animation-delay: 0.28s;
    }
</style>

<div class="dashboard-container">
    <!-- ===== HEADER ===== -->
    <div class="dashboard-header">
        <div class="header-content">
            <div class="header-left">
                <h1>📊 Dashboard Kasir</h1>
                <p>Kelola pesanan dan pantau transaksi BurgerKu</p>
            </div>
            <div class="header-right">
                <div class="header-time">
                    <span class="live-dot"></span>
                    <span id="liveTime"><?php echo e(now()->format('H:i:s')); ?></span>
                    <span style="opacity:0.4;">|</span>
                    <span><?php echo e(now()->format('d F Y')); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== STATISTICS ===== -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">📦</div>
            </div>
            <div class="stat-label">Total Order</div>
            <div class="stat-value" id="totalOrders"><?php echo e($totalOrders ?? 0); ?></div>
            <div class="stat-footer">
                <span class="stat-change up">↑ 12%</span>
                <span class="stat-change-label">dari bulan lalu</span>
            </div>
            <div class="stat-progress">
                <div class="bar blue" style="width: 85%;"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon yellow">⏳</div>
            </div>
            <div class="stat-label">Pending</div>
            <div class="stat-value" id="pendingOrders"><?php echo e($pendingOrders ?? 0); ?></div>
            <div class="stat-footer">
                <span class="stat-change down">↓ 3%</span>
                <span class="stat-change-label">dari kemarin</span>
            </div>
            <div class="stat-progress">
                <div class="bar yellow" style="width: 45%;"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon purple">⚙️</div>
            </div>
            <div class="stat-label">Processing</div>
            <div class="stat-value" id="processingOrders"><?php echo e($processingOrders ?? 0); ?></div>
            <div class="stat-footer">
                <span class="stat-change up">↑ 8%</span>
                <span class="stat-change-label">dari kemarin</span>
            </div>
            <div class="stat-progress">
                <div class="bar purple" style="width: 65%;"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon green">✅</div>
            </div>
            <div class="stat-label">Ready</div>
            <div class="stat-value" id="readyOrders"><?php echo e($readyOrders ?? 0); ?></div>
            <div class="stat-footer">
                <span class="stat-change up">↑ 5%</span>
                <span class="stat-change-label">dari kemarin</span>
            </div>
            <div class="stat-progress">
                <div class="bar green" style="width: 70%;"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon orange">💵</div>
            </div>
            <div class="stat-label">Revenue Hari Ini</div>
            <div class="stat-value" id="todayRevenue">Rp <?php echo e(number_format($todayRevenue ?? 0, 0, ',', '.')); ?></div>
            <div class="stat-footer">
                <span class="stat-change up">↑ 15%</span>
                <span class="stat-change-label">dari kemarin</span>
            </div>
            <div class="stat-progress">
                <div class="bar green" style="width: 90%;"></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon pink">👥</div>
            </div>
            <div class="stat-label">Customer Hari Ini</div>
            <div class="stat-value" id="todayCustomers"><?php echo e($todayCustomers ?? 0); ?></div>
            <div class="stat-footer">
                <span class="stat-change neutral">↔ 0%</span>
                <span class="stat-change-label">sama seperti kemarin</span>
            </div>
            <div class="stat-progress">
                <div class="bar blue" style="width: 60%;"></div>
            </div>
        </div>
    </div>

    <!-- ===== CHARTS ===== -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="card-header">
                <h3>📈 Grafik Pendapatan</h3>
                <div class="period-selector">
                    <button class="active" data-period="week">Minggu</button>
                    <button data-period="month">Bulan</button>
                    <button data-period="year">Tahun</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="card-header">
                <h3>📊 Status Pesanan</h3>
                <span style="font-size:0.7rem; color:var(--text-muted);">real-time</span>
            </div>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ===== LATEST ORDERS ===== -->
    <div class="orders-section">
        <div class="section-header">
            <h3>
                🕐 Pesanan Terbaru
                <?php if(isset($latestOrders) && $latestOrders->count() > 0): ?>
                <span class="badge-new"><?php echo e($latestOrders->count()); ?> baru</span>
                <?php endif; ?>
            </h3>
            <a href="<?php echo e(route('cashier.orders')); ?>" class="view-all">
                Lihat Semua →
            </a>
        </div>

        <div id="ordersList">
            <?php $__empty_1 = true; $__currentLoopData = $latestOrders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="order-item">
                <div class="order-info">
                    <span class="order-number">#<?php echo e($order->kode_order ?? $order->id); ?></span>
                    <span class="order-customer">👤 <?php echo e($order->nama_penerima ?? 'Customer'); ?></span>
                    <span class="order-time">🕐 <?php echo e($order->created_at ? $order->created_at->format('H:i') : now()->format('H:i')); ?></span>
                </div>
                <div class="order-right">
                    <span class="order-amount">Rp <?php echo e(number_format($order->total ?? 0, 0, ',', '.')); ?></span>
                    <span class="status-badge <?php echo e($order->status ?? 'pending'); ?>">
                        <?php echo e($order->status ?? 'Pending'); ?>

                    </span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="text-align:center; padding:40px 0; color:var(--text-muted);">
                <div style="font-size:2.5rem; margin-bottom:8px;">🛒</div>
                <p style="font-size:0.95rem; font-weight:500;">Belum ada pesanan</p>
                <p style="font-size:0.8rem;">Mulai transaksi di POS Terminal</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ===== CHART.JS ===== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ===== LIVE CLOCK =====
    function updateClock() {
        const now = new Date();
        const time = now.toTimeString().split(' ')[0];
        document.getElementById('liveTime').textContent = time;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // ===== REVENUE CHART =====
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    
    let revenueData = [120000, 150000, 180000, 220000, 200000, 250000, 300000];
    let revenueLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    
    <?php if(isset($chartData['revenue'])): ?>
        revenueData = <?php echo json_encode($chartData['revenue'], 15, 512) ?>;
    <?php endif; ?>
    
    let revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: revenueLabels,
            datasets: [{
                label: 'Pendapatan',
                data: revenueData,
                borderColor: '#4A90D9',
                backgroundColor: 'rgba(74, 144, 217, 0.06)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4A90D9',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#2C3E50',
                    titleColor: 'white',
                    bodyColor: 'white',
                    cornerRadius: 8,
                    padding: 10,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' },
                    ticks: {
                        color: '#9AB0C4',
                        font: { size: 10 },
                        callback: function(value) {
                            if (value >= 1000000) return (value / 1000000).toFixed(1) + 'jt';
                            if (value >= 1000) return (value / 1000).toFixed(0) + 'rb';
                            return value;
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#9AB0C4',
                        font: { size: 10 }
                    }
                }
            }
        }
    });

    // ===== STATUS CHART =====
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    
    let statusData = [0, 0, 0, 0];
    let statusLabels = ['Pending', 'Processing', 'Ready', 'Completed'];
    let statusColors = ['#F4C542', '#4A90D9', '#5CB87A', '#7C6FC7'];
    
    <?php if(isset($chartData['status'])): ?>
        statusData = <?php echo json_encode($chartData['status'], 15, 512) ?>;
    <?php endif; ?>
    
    let statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: statusColors,
                borderWidth: 2,
                borderColor: 'white'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 12,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { size: 11, weight: '500' },
                        color: '#6B8BA4'
                    }
                },
                tooltip: {
                    backgroundColor: '#2C3E50',
                    titleColor: 'white',
                    bodyColor: 'white',
                    cornerRadius: 8,
                    padding: 10,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            cutout: '68%'
        }
    });

    // ===== PERIOD SELECTOR =====
    document.querySelectorAll('.period-selector button').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.period-selector button').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const period = this.dataset.period;
            let newData = [];
            let newLabels = [];
            
            if (period === 'week') {
                newData = [120000, 150000, 180000, 220000, 200000, 250000, 300000];
                newLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            } else if (period === 'month') {
                newData = [300000, 450000, 380000, 520000, 480000, 600000, 550000, 700000, 650000, 800000, 750000, 900000];
                newLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            } else if (period === 'year') {
                newData = [5000000, 7500000, 6200000, 8800000, 9200000, 10500000];
                newLabels = ['2019', '2020', '2021', '2022', '2023', '2024'];
            }
            
            revenueChart.data.datasets[0].data = newData;
            revenueChart.data.labels = newLabels;
            revenueChart.update();
        });
    });

    // ===== STATS ANIMATION =====
    function animateStats() {
        const stats = document.querySelectorAll('.stat-card .stat-value');
        stats.forEach(stat => {
            const text = stat.textContent;
            const number = parseInt(text.replace(/[^0-9]/g, ''));
            if (number > 0 && number < 10000) {
                let current = 0;
                const increment = Math.ceil(number / 25);
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= number) {
                        current = number;
                        clearInterval(timer);
                    }
                    if (text.includes('Rp')) {
                        stat.textContent = 'Rp ' + current.toLocaleString();
                    } else {
                        stat.textContent = current;
                    }
                }, 25);
            }
        });
    }
    setTimeout(animateStats, 400);

    // ===== RESIZE =====
    function resizeCharts() {
        revenueChart.resize();
        statusChart.resize();
    }
    window.addEventListener('resize', resizeCharts);

    console.log('📊 Dashboard loaded successfully!');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/cashier/dashboard.blade.php ENDPATH**/ ?>