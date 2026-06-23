

<?php $__env->startSection('content'); ?>

<!-- Welcome -->

<div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-3xl p-8 text-white shadow-lg">

    <h1 class="text-4xl font-bold">
        Selamat Datang 👋
    </h1>

    <p class="mt-2 text-blue-100">
        Kelola seluruh aktivitas toko dengan mudah melalui POS Enterprise.
    </p>

</div>

<!-- Quick Action -->

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">

    <button class="bg-blue-600 text-white p-6 rounded-3xl shadow hover:scale-105 transition">

        <i class="fa-solid fa-plus text-3xl"></i>

        <p class="mt-3 font-semibold">
            Tambah Produk
        </p>

    </button>

    <button class="bg-green-600 text-white p-6 rounded-3xl shadow hover:scale-105 transition">

        <i class="fa-solid fa-cart-shopping text-3xl"></i>

        <p class="mt-3 font-semibold">
            Transaksi Baru
        </p>

    </button>

    <button class="bg-yellow-500 text-white p-6 rounded-3xl shadow hover:scale-105 transition">

        <i class="fa-solid fa-file-lines text-3xl"></i>

        <p class="mt-3 font-semibold">
            Cetak Laporan
        </p>

    </button>

    <button class="bg-purple-600 text-white p-6 rounded-3xl shadow hover:scale-105 transition">

        <i class="fa-solid fa-users text-3xl"></i>

        <p class="mt-3 font-semibold">
            Kelola User
        </p>

    </button>

</div>

<!-- Statistik -->

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">

    <div class="bg-white p-6 rounded-3xl shadow hover:shadow-xl hover:-translate-y-2 transition">

        <div class="flex justify-between">

            <div>
                <p class="text-gray-500">Pendapatan Hari Ini</p>
                <h1 class="text-3xl font-bold mt-2">Rp 12.500.000</h1>
                <p class="text-green-500 mt-2">↑ 12%</p>
            </div>

            <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                <i class="fa-solid fa-money-bill-wave text-3xl text-blue-600"></i>
            </div>

        </div>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow hover:shadow-xl hover:-translate-y-2 transition">

        <div class="flex justify-between">

            <div>
                <p class="text-gray-500">Transaksi</p>
                <h1 class="text-3xl font-bold mt-2">125</h1>
                <p class="text-green-500 mt-2">↑ 8%</p>
            </div>

            <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                <i class="fa-solid fa-cart-shopping text-3xl text-green-600"></i>
            </div>

        </div>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow hover:shadow-xl hover:-translate-y-2 transition">

        <div class="flex justify-between">

            <div>
                <p class="text-gray-500">Produk</p>
                <h1 class="text-3xl font-bold mt-2">240</h1>
                <p class="text-green-500 mt-2">↑ 5%</p>
            </div>

            <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center">
                <i class="fa-solid fa-box text-3xl text-yellow-500"></i>
            </div>

        </div>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow hover:shadow-xl hover:-translate-y-2 transition">

        <div class="flex justify-between">

            <div>
                <p class="text-gray-500">Kasir Aktif</p>
                <h1 class="text-3xl font-bold mt-2">10</h1>
                <p class="text-green-500 mt-2">↑ 2%</p>
            </div>

            <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center">
                <i class="fa-solid fa-users text-3xl text-purple-600"></i>
            </div>

        </div>

    </div>

</div>

<!-- Grafik -->

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">

    <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow">

        <h2 class="font-bold text-xl mb-6">
            Grafik Penjualan Mingguan
        </h2>

        <canvas id="salesChart"></canvas>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow">

        <h2 class="font-bold text-xl mb-6">
            Aktivitas Terbaru
        </h2>

        <div class="space-y-5 h-[350px] overflow-y-auto">

            <div class="border-l-4 border-blue-600 pl-4">
                <h4 class="font-semibold">Transaksi berhasil</h4>
                <p class="text-sm text-slate-500">2 menit lalu</p>
            </div>

            <div class="border-l-4 border-green-600 pl-4">
                <h4 class="font-semibold">Produk baru ditambahkan</h4>
                <p class="text-sm text-slate-500">10 menit lalu</p>
            </div>

            <div class="border-l-4 border-yellow-500 pl-4">
                <h4 class="font-semibold">Kasir login</h4>
                <p class="text-sm text-slate-500">15 menit lalu</p>
            </div>

        </div>

    </div>

</div>

<script>

new Chart(document.getElementById('salesChart'), {

    type: 'line',

    data: {
        labels: ['Sen','Sel','Rab','Kam','Jum','Sab','Min'],

        datasets: [{
            label: 'Penjualan',
            data: [120,190,300,250,220,500,400],
            borderColor: '#2563EB',
            backgroundColor: 'rgba(37,99,235,0.1)',
            fill: true,
            tension: .4
        }]
    }

});

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>