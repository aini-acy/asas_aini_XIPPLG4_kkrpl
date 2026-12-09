
<?php $__env->startSection('content'); ?>
<div class="bg-gradient-to-r from-purple-400 to-purple-200 rounded-2xl p-5 flex justify-between items-center text-white">
    <div class="flex gap-3 items-center"><span class="text-4xl">👥</span><div><h1 class="font-bold text-xl">Data Guru</h1><p class="text-sm">Daftar guru pengajar di jurusan PPLG</p></div></div>
    <a href="/tambah-guru" class="bg-purple-700 px-4 py-2 rounded-full text-white text-sm">+ Tambah Data</a>
</div>
<div class="bg-white rounded-2xl shadow mt-5 overflow-hidden">
    <table class="w-full text-sm text-center">
        <tr class="bg-purple-100 text-purple-900"><th class="p-3">No</th><th>Nama Guru</th><th>Mapel</th><th>Aksi</th></tr>
        <tr><td class="p-3">1</td><td>Pak bintang</td><td>Dasar Pemrograman</td><td>👁️ ✏️ 🗑️</td></tr>
        <tr class="bg-gray-50"><td class="p-3">2</td><td>ibu suminar</td><td>Basis Data</td><td>👁️ ✏️ 🗑️</td></tr>
        <tr><td class="p-3">3</td><td>ibu imas</td><td>Pengembangan Game</td><td>👁️ ✏️ 🗑️</td></tr>
        <tr class="bg-gray-50"><td class="p-3">4</td><td>Pak andi</td><td>Pemrograman Web</td><td>👁️ ✏️ 🗑️</td></tr>
        <tr><td class="p-3">5</td><td>Pak deni</td><td>Jaringan Komputer</td><td>👁️ ✏️ 🗑️</td></tr>
    </table>
    <div class="flex justify-center gap-2 py-3"><span>‹</span><span class="bg-purple-600 text-white w-6 h-6 rounded flex items-center justify-center">1</span><span>2</span><span>›</span></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/guru.blade.php ENDPATH**/ ?>