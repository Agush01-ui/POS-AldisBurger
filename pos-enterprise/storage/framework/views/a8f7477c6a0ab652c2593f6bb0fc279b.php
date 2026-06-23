

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --primary: #4A90D9;
        --primary-light: #6BA8E8;
        --primary-lighter: #D6E8F8;
        --primary-lightest: #EBF3FB;
        --primary-dark: #3A7BC8;
        --success: #5CB87A;
        --danger: #E87474;
        --warning: #F4C542;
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
        --transition: all 0.3s ease;
    }

    .order-detail-page {
        padding: 24px;
        background: var(--bg-main);
        min-height: calc(100vh - 80px);
        max-width: 1200px;
        margin: 0 auto;
    }

    /* ===== HEADER ===== */
    .detail-header {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        padding: 24px 32px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }
    .detail-header .header-left h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .detail-header .header-left h1 .order-code {
        background: var(--primary-lightest);
        color: var(--primary);
        font-size: 0.9rem;
        padding: 2px 16px;
        border-radius: 20px;
        font-weight: 600;
    }
    .detail-header .header-left .meta {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 4px;
        flex-wrap: wrap;
    }
    .detail-header .header-left .meta .date {
        color: var(--text-secondary);
        font-size: 0.9rem;
    }
    .detail-header .header-left .meta .copy-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        font-size: 0.8rem;
        padding: 4px 8px;
        border-radius: 6px;
        transition: var(--transition);
    }
    .detail-header .header-left .meta .copy-btn:hover {
        background: var(--primary-lightest);
        color: var(--primary);
    }
    .detail-header .header-right {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .detail-header .header-right .btn {
        padding: 10px 20px;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    .detail-header .header-right .btn-back {
        background: var(--border-light);
        color: var(--text-secondary);
    }
    .detail-header .header-right .btn-back:hover {
        background: #D5DDE8;
        transform: translateY(-2px);
    }
    .detail-header .header-right .btn-preview {
        background: var(--primary);
        color: white;
    }
    .detail-header .header-right .btn-preview:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(74, 144, 217, 0.3);
    }
    .detail-header .header-right .btn-pdf {
        background: var(--success);
        color: white;
    }
    .detail-header .header-right .btn-pdf:hover {
        background: #4CAF7A;
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(92, 184, 122, 0.3);
    }

    /* ===== STATUS CARD ===== */
    .status-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 20px 24px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .status-card .status-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .status-card .status-left .label {
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.9rem;
    }
    .status-card .status-left .status-badge {
        padding: 6px 20px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .status-card .status-left .status-badge .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        animation: pulse-dot 2s infinite;
    }
    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(0.8); }
    }
    .status-badge.pending { background: #FEF7E6; color: #C49B3A; }
    .status-badge.pending .dot { background: #F4C542; }
    .status-badge.paid { background: #E6F7ED; color: #5CB87A; }
    .status-badge.paid .dot { background: #5CB87A; }
    .status-badge.processing { background: var(--primary-lightest); color: var(--primary); }
    .status-badge.processing .dot { background: var(--primary); }
    .status-badge.ready { background: #E6F7ED; color: #5CB87A; }
    .status-badge.ready .dot { background: #5CB87A; }
    .status-badge.completed { background: #E6F7ED; color: #5CB87A; }
    .status-badge.completed .dot { background: #5CB87A; }
    .status-badge.cancelled { background: #FDE8E8; color: var(--danger); }
    .status-badge.cancelled .dot { background: var(--danger); }
    
    .status-card .status-right {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .status-card .status-right .status-label {
        font-size: 0.75rem;
        color: var(--text-muted);
    }
    .status-card .status-right .status-time {
        font-size: 0.8rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* ===== GRID ===== */
    .detail-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    /* ===== CARD ===== */
    .detail-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
        transition: var(--transition);
    }
    .detail-card:hover {
        box-shadow: var(--shadow-md);
    }
    .detail-card .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border-light);
    }
    .detail-card .card-title .badge-count {
        background: var(--primary-lightest);
        color: var(--primary);
        padding: 0 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    /* ===== CUSTOMER INFO ===== */
    .customer-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 24px;
    }
    .customer-grid .customer-item {
        display: flex;
        flex-direction: column;
    }
    .customer-grid .customer-item.full {
        grid-column: 1 / -1;
    }
    .customer-grid .customer-item .label {
        font-size: 0.7rem;
        color: var(--text-muted);
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .customer-grid .customer-item .value {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-top: 2px;
        word-break: break-word;
    }
    .customer-grid .customer-item .value .empty {
        color: var(--text-muted);
        font-weight: 400;
    }

    /* ===== ITEMS TABLE ===== */
    .items-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }
    .items-table thead {
        background: var(--bg-main);
        border-radius: var(--radius-sm);
    }
    .items-table thead th {
        padding: 10px 14px;
        text-align: left;
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .items-table thead th:last-child {
        text-align: right;
    }
    .items-table tbody tr {
        border-bottom: 1px solid var(--border-light);
        transition: var(--transition);
    }
    .items-table tbody tr:last-child {
        border-bottom: none;
    }
    .items-table tbody tr:hover {
        background: var(--primary-lightest);
    }
    .items-table tbody td {
        padding: 10px 14px;
        color: var(--text-primary);
        vertical-align: middle;
    }
    .items-table tbody td:last-child {
        text-align: right;
    }
    .items-table tbody td .product-name {
        font-weight: 600;
        color: var(--text-primary);
    }
    .items-table tbody td .product-detail {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    /* ===== SUMMARY ===== */
    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 0.95rem;
        color: var(--text-secondary);
    }
    .summary-item .label {
        font-weight: 500;
    }
    .summary-item .value {
        font-weight: 600;
        color: var(--text-primary);
    }
    .summary-item.total {
        padding-top: 12px;
        margin-top: 8px;
        border-top: 2px solid var(--border-light);
        font-size: 1.2rem;
    }
    .summary-item.total .label {
        font-weight: 700;
        color: var(--text-primary);
    }
    .summary-item.total .value {
        color: var(--primary);
        font-weight: 800;
        font-size: 1.4rem;
    }
    .summary-item .payment-method {
        text-transform: uppercase;
        font-weight: 600;
        color: var(--primary);
    }

    /* ===== UPDATE STATUS ===== */
    .update-status-card {
        background: var(--bg-card);
        border-radius: var(--radius-md);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-light);
    }
    .update-status-card .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border-light);
    }
    .update-status-card form {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .update-status-card form select {
        flex: 1;
        min-width: 200px;
        padding: 10px 16px;
        border: 2px solid var(--border-light);
        border-radius: var(--radius-sm);
        font-size: 0.9rem;
        background: var(--bg-main);
        color: var(--text-primary);
        outline: none;
        transition: var(--transition);
        cursor: pointer;
    }
    .update-status-card form select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(74, 144, 217, 0.06);
    }
    .update-status-card form .btn-save {
        padding: 10px 28px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    .update-status-card form .btn-save:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(74, 144, 217, 0.3);
    }

    /* ===== TOAST ===== */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: var(--success);
        color: white;
        padding: 14px 24px;
        border-radius: var(--radius-sm);
        font-weight: 600;
        font-size: 0.95rem;
        box-shadow: var(--shadow-lg);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideDown 0.4s ease;
    }
    .toast.error {
        background: var(--danger);
    }
    @keyframes slideDown {
        from { transform: translateY(-100px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .toast .emoji { font-size: 1.2rem; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .order-detail-page { padding: 16px; }
        .detail-header { padding: 20px; flex-direction: column; align-items: stretch; }
        .detail-header .header-left h1 { font-size: 1.3rem; flex-wrap: wrap; }
        .detail-header .header-right { justify-content: stretch; }
        .detail-header .header-right .btn { flex: 1; justify-content: center; }
        .status-card { flex-direction: column; align-items: stretch; }
        .status-card .status-left { flex-wrap: wrap; }
        .customer-grid { grid-template-columns: 1fr; }
        .customer-grid .customer-item.full { grid-column: 1; }
        .detail-card { padding: 16px; }
        .items-table thead { display: none; }
        .items-table tbody tr { 
            display: block; 
            margin-bottom: 8px; 
            border: 1px solid var(--border-light); 
            border-radius: var(--radius-sm);
            padding: 8px;
        }
        .items-table tbody td { 
            display: block; 
            padding: 4px 8px; 
            border: none;
            text-align: left !important;
        }
        .items-table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: var(--text-secondary);
            display: inline-block;
            width: 80px;
            font-size: 0.7rem;
        }
        .items-table tbody td:last-child { text-align: left !important; }
        .update-status-card form { flex-direction: column; }
        .update-status-card form select { min-width: 0; }
        .update-status-card form .btn-save { justify-content: center; }
        .summary-item.total { font-size: 1rem; }
        .summary-item.total .value { font-size: 1.1rem; }
    }
    @media (max-width: 480px) {
        .detail-header .header-left h1 { font-size: 1.1rem; }
        .detail-header .header-left h1 .order-code { font-size: 0.7rem; padding: 2px 10px; }
        .detail-header .header-right .btn { font-size: 0.75rem; padding: 8px 12px; }
        .status-card .status-left .status-badge { font-size: 0.75rem; padding: 4px 14px; }
    }
</style>

<div class="order-detail-page">
    <!-- ===== TOAST ===== -->
    <?php if(session('success')): ?>
    <div class="toast" id="toast">
        <span class="emoji">✅</span>
        <?php echo e(session('success')); ?>

    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) toast.remove();
        }, 3000);
    </script>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="toast error" id="toast">
        <span class="emoji">❌</span>
        <?php echo e(session('error')); ?>

    </div>
    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) toast.remove();
        }, 3000);
    </script>
    <?php endif; ?>

    <!-- ===== HEADER ===== -->
    <div class="detail-header">
        <div class="header-left">
            <h1>
                📋 Detail Pesanan
                <span class="order-code">#<?php echo e($order->kode_order); ?></span>
            </h1>
            <div class="meta">
                <span class="date">🕐 <?php echo e($order->created_at->format('d M Y H:i')); ?></span>
                <button class="copy-btn" onclick="copyCode('<?php echo e($order->kode_order); ?>')">
                    📋 Salin Kode
                </button>
            </div>
        </div>
        <div class="header-right">
            <a href="<?php echo e(route('cashier.orders')); ?>" class="btn btn-back">
                ← Kembali
            </a>
            <a href="<?php echo e(route('cashier.receipt.preview', $order->id)); ?>" class="btn btn-preview">
                👁️ Lihat Struk
            </a>
            <a href="<?php echo e(route('cashier.receipt', $order->id)); ?>" class="btn btn-pdf">
                🖨️ Download PDF
            </a>
        </div>
    </div>

    <!-- ===== STATUS ===== -->
    <div class="status-card">
        <div class="status-left">
            <span class="label">Status Pesanan</span>
            <span class="status-badge <?php echo e($order->status ?? 'pending'); ?>">
                <span class="dot"></span>
                <?php echo e(ucfirst($order->status ?? 'Pending')); ?>

            </span>
        </div>
        <div class="status-right">
            <span class="status-label">Terakhir diupdate</span>
            <span class="status-time">
                <?php echo e($order->updated_at ? $order->updated_at->format('d M Y H:i') : '-'); ?>

            </span>
        </div>
    </div>

    <!-- ===== GRID ===== -->
    <div class="detail-grid">
        <!-- Left Column -->
        <div>
            <!-- Customer Info -->
            <div class="detail-card" style="margin-bottom:20px;">
                <div class="card-title">
                    👤 Informasi Pelanggan
                </div>
                <div class="customer-grid">
                    <div class="customer-item">
                        <span class="label">Nama</span>
                        <span class="value"><?php echo e($order->nama_penerima ?? 'Guest'); ?></span>
                    </div>
                    <div class="customer-item">
                        <span class="label">No HP</span>
                        <span class="value"><?php echo e($order->phone ?? $order->customer_phone ?? '-'); ?></span>
                    </div>
                    <div class="customer-item full">
                        <span class="label">Alamat</span>
                        <span class="value"><?php echo e($order->alamat ?? '-'); ?></span>
                    </div>
                    <div class="customer-item full">
                        <span class="label">Catatan</span>
                        <span class="value"><?php echo e($order->catatan ?? '-'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="detail-card">
                <div class="card-title">
                    🛒 Item Pesanan
                    <span class="badge-count"><?php echo e($order->items->count()); ?></span>
                </div>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th style="text-align:center;">Qty</th>
                            <th style="text-align:right;">Harga</th>
                            <th style="text-align:right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td data-label="Produk">
                                <div class="product-name"><?php echo e($item->product->nama_produk ?? $item->nama ?? 'Product'); ?></div>
                            </td>
                            <td data-label="Qty" style="text-align:center;"><?php echo e($item->qty); ?></td>
                            <td data-label="Harga" style="text-align:right;">
                                Rp <?php echo e(number_format($item->price ?? $item->harga, 0, ',', '.')); ?>

                            </td>
                            <td data-label="Subtotal" style="text-align:right;">
                                <strong>Rp <?php echo e(number_format($item->subtotal ?? $item->price * $item->qty, 0, ',', '.')); ?></strong>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Column -->
        <div>
            <!-- Summary -->
            <div class="detail-card" style="margin-bottom:20px;">
                <div class="card-title">💰 Ringkasan Pembayaran</div>
                <div class="summary-item">
                    <span class="label">Subtotal</span>
                    <span class="value">Rp <?php echo e(number_format($order->subtotal ?? $order->total / 1.11, 0, ',', '.')); ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Pajak 11%</span>
                    <span class="value">Rp <?php echo e(number_format($order->tax ?? $order->total * 0.11, 0, ',', '.')); ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Metode Pembayaran</span>
                    <span class="value payment-method"><?php echo e($order->payment_method ?? 'Cash'); ?></span>
                </div>
                <div class="summary-item total">
                    <span class="label">Total</span>
                    <span class="value">Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                </div>
            </div>

            <!-- Update Status -->
            <div class="update-status-card">
                <div class="card-title">⚡ Update Status</div>
                <form action="<?php echo e(route('cashier.orders.update', $order->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <select name="status">
                        <option value="pending" <?php echo e($order->status == 'pending' ? 'selected' : ''); ?>>🟡 Pending</option>
                        <option value="paid" <?php echo e($order->status == 'paid' ? 'selected' : ''); ?>>💳 Paid</option>
                        <option value="processing" <?php echo e($order->status == 'processing' ? 'selected' : ''); ?>>👨‍🍳 Processing</option>
                        <option value="ready" <?php echo e($order->status == 'ready' ? 'selected' : ''); ?>>🔔 Ready</option>
                        <option value="completed" <?php echo e($order->status == 'completed' ? 'selected' : ''); ?>>✅ Completed</option>
                        <option value="cancelled" <?php echo e($order->status == 'cancelled' ? 'selected' : ''); ?>>❌ Cancelled</option>
                    </select>
                    <button type="submit" class="btn-save">
                        💾 Simpan Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ===== COPY CODE =====
    window.copyCode = function(code) {
        navigator.clipboard.writeText(code).then(() => {
            showToast('Kode order disalin!', '📋');
        }).catch(() => {
            const input = document.createElement('input');
            input.value = code;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            showToast('Kode order disalin!', '📋');
        });
    };

    // ===== TOAST =====
    function showToast(message, emoji = '✅') {
        const existing = document.getElementById('toast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.id = 'toast';
        toast.innerHTML = `<span class="emoji">${emoji}</span> ${message}`;
        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast) toast.remove();
        }, 3000);
    }

    // ===== CONFIRM STATUS CHANGE =====
    document.querySelector('.update-status-card form')?.addEventListener('submit', function(e) {
        const select = this.querySelector('select');
        const statusMap = {
            'pending': 'Pending',
            'paid': 'Paid',
            'processing': 'Processing',
            'ready': 'Ready',
            'completed': 'Completed',
            'cancelled': 'Cancelled'
        };
        if (!confirm(`Yakin ingin mengubah status menjadi "${statusMap[select.value] || select.value}"?`)) {
            e.preventDefault();
        }
    });

    console.log('📋 Order detail page loaded!');
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/cashier/orders/show.blade.php ENDPATH**/ ?>