

<?php $__env->startSection('content'); ?>

<!-- Header -->

<div class="bg-gradient-to-r from-blue-700 to-blue-500 rounded-3xl p-8 text-white shadow-lg mb-8">

```
<div class="flex justify-between items-center">

    <div>

        <h1 class="text-4xl font-bold">
            Product Management 📦
        </h1>

        <p class="mt-2 text-blue-100">
            Kelola seluruh produk toko dengan mudah dan efisien.
        </p>

    </div>

    <div class="hidden md:block">

        <i class="fa-solid fa-boxes-stacked text-7xl opacity-30"></i>

    </div>

</div>
```

</div>

<!-- Statistik -->

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

```
<div class="bg-white rounded-3xl p-6 shadow hover:shadow-xl transition-all duration-300">

    <div class="flex justify-between items-center">

        <div>

            <p class="text-gray-500 text-sm">
                Total Produk
            </p>

            <h2 class="text-3xl font-bold mt-2">
                <?php echo e($products->count()); ?>

            </h2>

        </div>

        <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center">

            <i class="fa-solid fa-box text-2xl text-blue-600"></i>

        </div>

    </div>

</div>

<div class="bg-white rounded-3xl p-6 shadow hover:shadow-xl transition-all duration-300">

    <div class="flex justify-between items-center">

        <div>

            <p class="text-gray-500 text-sm">
                Kategori
            </p>

            <h2 class="text-3xl font-bold mt-2">
                0
            </h2>

        </div>

        <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center">

            <i class="fa-solid fa-tags text-2xl text-green-600"></i>

        </div>

    </div>

</div>

<div class="bg-white rounded-3xl p-6 shadow hover:shadow-xl transition-all duration-300">

    <div class="flex justify-between items-center">

        <div>

            <p class="text-gray-500 text-sm">
                Total Stok
            </p>

            <h2 class="text-3xl font-bold mt-2">
                0
            </h2>

        </div>

        <div class="w-16 h-16 rounded-2xl bg-yellow-100 flex items-center justify-center">

            <i class="fa-solid fa-warehouse text-2xl text-yellow-500"></i>

        </div>

    </div>

</div>

<div class="bg-white rounded-3xl p-6 shadow hover:shadow-xl transition-all duration-300">

    <div class="flex justify-between items-center">

        <div>

            <p class="text-gray-500 text-sm">
                Nilai Inventaris
            </p>

            <h2 class="text-3xl font-bold mt-2">
                Rp 0
            </h2>

        </div>

        <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center">

            <i class="fa-solid fa-money-bill-wave text-2xl text-purple-600"></i>

        </div>

    </div>

</div>
```

</div>

<!-- Toolbar -->

<div class="bg-white rounded-3xl shadow p-6 mb-6">

```
<div class="flex flex-col lg:flex-row gap-4 justify-between">

    <div class="relative">

        <input
            type="text"
            placeholder="Cari produk..."
            class="w-full lg:w-96 bg-slate-100 rounded-xl pl-12 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

        <i class="fa-solid fa-magnifying-glass absolute left-4 top-4 text-gray-400"></i>

    </div>

    <div class="flex gap-3">

        <button
            class="px-5 py-3 rounded-xl border border-slate-200 hover:bg-slate-50">

            <i class="fa-solid fa-filter mr-2"></i>
            Filter

        </button>

        <button
            class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700 transition">

          <a href="<?php echo e(route('products.create')); ?>"
   class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700">

    <i class="fa-solid fa-plus mr-2"></i>
    Tambah Produk

</a>

        </button>

    </div>

</div>
```

</div>

<!-- Tabel Produk -->

<div class="bg-white rounded-3xl shadow overflow-hidden">

```
<div class="p-6 border-b">

    <h2 class="font-bold text-xl">
        Daftar Produk
    </h2>

</div>

<div class="overflow-x-auto">

    <table class="w-full">

        <thead class="bg-slate-50">

            <tr>

                <th class="text-left p-5">
                    Produk
                </th>

                <th class="text-left p-5">
                    Kategori
                </th>

                <th class="text-left p-5">
                    Harga
                </th>

                <th class="text-left p-5">
                    Stok
                </th>

                <th class="text-center p-5">
                    Aksi
                </th>

            </tr>

        </thead>

        <tbody>

            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

            <tr class="border-b hover:bg-slate-50 transition">

                <td class="p-5">

                   <div class="flex items-center gap-4">

    <?php if($product->gambar): ?>

        <img
            src="<?php echo e(asset('storage/' . $product->gambar)); ?>"
            alt="<?php echo e($product->nama_produk); ?>"
            class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shadow-sm">

    <?php else: ?>

        <div
            class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center">

            <i class="fa-solid fa-box text-blue-600 text-xl"></i>

        </div>

    <?php endif; ?>

    <div>

        <h4 class="font-semibold text-slate-800">
            <?php echo e($product->nama_produk); ?>

        </h4>

        <p class="text-sm text-slate-500">
            <?php echo e($product->kode_produk); ?>

        </p>

    </div>

</div>

                </td>

                <td class="p-5">
                    -
                </td>

                <td class="p-5 font-semibold">
                    Rp <?php echo e(number_format($product->harga,0,',','.')); ?>

                </td>

                <td class="p-5">

                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">

                        <?php echo e($product->stok); ?> Unit

                    </span>

                </td>
<td class="p-5 text-center">

    <a
        href="<?php echo e(route('products.edit', $product->id)); ?>"
        class="bg-yellow-500 text-white px-3 py-2 rounded-lg hover:bg-yellow-600">

        <i class="fa-solid fa-pen"></i>

    </a>

    <button
        type="button"
        onclick="openDeleteModal(<?php echo e($product->id); ?>)"
        class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 ml-2">

        <i class="fa-solid fa-trash"></i>

    </button>

</td>

            </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <tr>

                <td colspan="5" class="text-center py-16">

                    <div class="flex flex-col items-center">

                        <i class="fa-solid fa-box-open text-6xl text-slate-300 mb-4"></i>

                        <h3 class="font-semibold text-xl">
                            Belum Ada Produk
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Tambahkan produk pertama untuk mulai berjualan.
                        </p>

                    </div>

                </td>

            </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>
```

</div>

<!-- Delete Modal -->

<div
    id="deleteModal"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white rounded-3xl p-8 w-full max-w-md shadow-2xl">

        <div class="text-center">

            <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-4">

                <i class="fa-solid fa-trash text-red-600 text-3xl"></i>

            </div>

            <h2 class="text-2xl font-bold mb-3">
                Hapus Produk?
            </h2>

            <p class="text-gray-500 mb-6">
                Apakah Anda yakin ingin menghapus produk ini?
                Tindakan ini tidak dapat dibatalkan.
            </p>

            <form
                id="deleteForm"
                method="POST">

                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <div class="flex justify-center gap-4">

                    <button
                        type="button"
                        onclick="closeDeleteModal()"
                        class="px-5 py-3 rounded-xl bg-gray-200 hover:bg-gray-300">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="px-5 py-3 rounded-xl bg-red-600 text-white hover:bg-red-700">

                        Hapus

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

function openDeleteModal(id)
{
    document
        .getElementById('deleteModal')
        .classList.remove('hidden');

    document
        .getElementById('deleteModal')
        .classList.add('flex');

    document
        .getElementById('deleteForm')
        .action = '/products/' + id;
}

function closeDeleteModal()
{
    document
        .getElementById('deleteModal')
        .classList.add('hidden');

    document
        .getElementById('deleteModal')
        .classList.remove('flex');
}

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\pos-enterprise\resources\views/products/index.blade.php ENDPATH**/ ?>