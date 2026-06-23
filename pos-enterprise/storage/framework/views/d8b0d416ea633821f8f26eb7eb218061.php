<div class="w-72 bg-white shadow-xl min-h-screen p-6 flex flex-col">

    <div class="flex items-center gap-4 mb-10">

        <div class="w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-2xl font-bold">
            P
        </div>

        <div>
            <h1 class="font-bold text-2xl text-slate-800">
                POS Enterprise
            </h1>

            <p class="text-slate-500 text-sm">
                Administrator
            </p>
        </div>

    </div>

    <nav class="space-y-3">

        <a href="<?php echo e(route('admin.dashboard')); ?>"
            class="flex items-center gap-3 p-4 rounded-2xl bg-blue-600 text-white">

            <i class="fa-solid fa-chart-line"></i>
            Dashboard

        </a>

        <a href="<?php echo e(route('products.index')); ?>"
            class="flex items-center gap-3 p-4 rounded-2xl hover:bg-blue-50">

            <i class="fa-solid fa-box text-blue-600"></i>
            Produk

        </a>

        <a href="#"
            class="flex items-center gap-3 p-4 rounded-2xl hover:bg-blue-50">

            <i class="fa-solid fa-tags text-green-600"></i>
            Kategori

        </a>

        <a href="#"
            class="flex items-center gap-3 p-4 rounded-2xl hover:bg-blue-50">

            <i class="fa-solid fa-users text-purple-600"></i>
            Pengguna

        </a>

        <a href="#"
            class="flex items-center gap-3 p-4 rounded-2xl hover:bg-blue-50">

            <i class="fa-solid fa-chart-column text-yellow-500"></i>
            Laporan

        </a>

    </nav>

</div><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/layouts/admin-sidebar.blade.php ENDPATH**/ ?>