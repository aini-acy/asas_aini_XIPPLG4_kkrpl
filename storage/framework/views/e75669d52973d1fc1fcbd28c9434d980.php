
<?php $__env->startSection('content'); ?>
<div class="bg-gradient-to-r from-purple-400 to-purple-200 rounded-2xl p-5 flex justify-between items-center text-white">
    <div class="flex gap-3 items-center"><span class="text-4xl">👤</span><div><h1 class="font-bold text-xl">Profil</h1><p class="text-sm">Informasi akun admin PPLG</p></div></div>
    <a href="/edit-profil" class="bg-purple-700 text-white px-4 py-2 rounded-full text-sm">✏️ Edit Profil</a>
</div>
<div class="bg-white rounded-2xl shadow mt-5 p-6 flex gap-10">
    <div class="text-center"><div class="w-32 h-32 bg-purple-200 rounded-full mx-auto flex items-center justify-center text-6xl">👤</div><b class="block mt-3">Admin</b><span class="bg-purple-100 text-purple-700 text-xs px-3 py-1 rounded-full">Administrator</span></div>
    <div class="flex-1 space-y-3 text-sm">
        <div class="flex gap-4"><span class="w-32">👤 Nama</span><span class="flex-1 bg-gray-50 border rounded-lg px-3 py-2">Admin</span></div>
        <div class="flex gap-4"><span class="w-32">✉️ Email</span><span class="flex-1 bg-gray-50 border rounded-lg px-3 py-2">admin@smkn4-tasikmalaya.sch.id</span></div>
        <div class="flex gap-4"><span class="w-32">🎓 Jurusan</span><span class="flex-1 bg-gray-50 border rounded-lg px-3 py-2">PPLG</span></div>
        <div class="flex gap-4"><span class="w-32">📞 No. Telepon</span><span class="flex-1 bg-gray-50 border rounded-lg px-3 py-2">0812-3456-7890</span></div>
    </div>
</div>
<a href="/" class="inline-block mt-4 bg-purple-600 text-white text-sm px-4 py-2 rounded-full">← Kembali</a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/profil.blade.php ENDPATH**/ ?>