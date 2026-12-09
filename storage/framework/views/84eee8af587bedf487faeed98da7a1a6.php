
<?php $__env->startSection('content'); ?>

<div class="flex gap-5">
  <!-- KIRI -->
  <div class="flex-1 space-y-5">
    <!-- BANNER -->
    <div class="bg-[#EDE9FE] rounded-[20px] p-6 flex justify-between items-center overflow-hidden">
      <div>
        <h1 class="text-[28px] font-extrabold text-[#2E1065] leading-tight">Selamat Datang Di<br>Jurusan PPLG</h1>
        <p class="text-[12px] text-gray-600 mt-2 leading-relaxed">"Pengembangan Perangkat<br>Lunak Dan Gim"</p>
        <a href="/detail-pplg" class="inline-block mt-3 bg-[#C4B5FD] text-[#2E1065] px-3 py-1.5 rounded-full text-[11px] font-semibold">Jelajahi Jurusan →</a>
      </div>
      <img src="https://i.pinimg.com/736x/72/01/92/720192416ba1e2cad80881c96be57ade.jpg" class="w-[160px] h-[140px] object-cover rounded-[15px]">
    </div>

    <!-- BAWAH BANNER -->
    <div class="grid grid-cols-2 gap-5">
      <!-- TENTANG JURUSAN -->
      <div class="bg-white rounded-[20px] p-5 shadow-sm">
        <h2 class="font-bold text-[14px] text-[#2E1065]">ℹ️ Tentang Jurusan</h2>
        <p class="text-[12px] text-gray-600 mt-2 leading-relaxed">PPLG adalah jurusan yang fokus pada pengembangan perangkat lunak dan gim. Di sini, siswa belajar tentang pemrograman, desain, dan teknologi terkini.</p>
        <a href="/detail-pplg" class="inline-block mt-3 bg-[#7C3AED] text-white px-3 py-1.5 rounded-full text-[11px] font-semibold">Selengkapnya →</a>
      </div>

      <!-- FASILITAS -->
      <div class="bg-white rounded-[20px] p-5 shadow-sm">
        <h2 class="font-bold text-[14px] text-[#2E1065]">⭐ Fasilitas</h2>
        <ul class="text-[12px] text-gray-600 mt-2 space-y-1">
          <li>✔ Laboratorium Komputer</li>
          <li>✔ Ruang Belajar Nyaman</li>
          <li>✔ Akses Internet</li>
        </ul>
        <a href="/fasilitas" class="inline-block mt-3 bg-[#7C3AED] text-white px-3 py-1.5 rounded-full text-[11px] font-semibold">Lihat Fasilitas →</a>
      </div>
    </div>
  </div>

  <!-- KANAN -->
  <div class="w-[300px] space-y-5">
    <!-- DATA PPLG -->
    <div class="bg-white rounded-[20px] p-4 shadow-sm">
      <div class="bg-[#C4B5FD] rounded-xl p-3 flex items-center gap-2">
        <span class="text-[18px]">👥</span>
        <div><b class="text-[13px] text-[#2E1065]">Data PPLG</b><p class="text-[10px] text-[#2E1065]">Data Jurusan PPLG</p></div>
      </div>
      <div class="mt-3 space-y-3">
        <div class="flex items-center gap-3">
          <img src="https://i.pinimg.com/736x/25/05/66/2505667a0b3ab260f2f2e7b97d9cbd18.jpg" class="w-9 h-9 rounded-full object-cover">
          <div><b class="text-[12px]">Pak bintang</b><p class="text-[10px] text-gray-500">pengajar dasar</p></div>
        </div>
        <div class="flex items-center gap-3">
          <img src="https://i.pinimg.com/736x/14/fa/4e/14fa4e1bd9e18bf590bc7d2e5a7bfe4a.jpg" class="w-9 h-9 rounded-full object-cover">
          <div><b class="text-[12px]">ibu suminar</b><p class="text-[10px] text-gray-500">Basis Data</p></div>
        </div>
        <div class="flex items-center gap-3">
          <img src="https://i.pinimg.com/736x/1f/c5/fe/1fc5fe8aeded4938b2ddc0c294927098.jpg" class="w-9 h-9 rounded-full object-cover">
          <div><b class="text-[12px]">ibu imas</b><p class="text-[10px] text-gray-500">Pengembangan Game</p></div>
        </div>
      </div>
      <p class="text-right text-[11px] text-gray-400 mt-3">Selengkapnya</p>
    </div>

    <!-- PROFIL AINI -->
    <div class="bg-white rounded-[20px] p-5 shadow-sm text-center">
      <img src="https://i.pinimg.com/736x/c1/0a/63/c10a632e2403f5ac1ca48090e56be568.jpg" class="w-[70px] h-[70px] rounded-full object-cover mx-auto">
      <h3 class="font-bold text-[14px] mt-2">Aini Cahyaa</h3>
      <p class="text-[11px] text-gray-600 mt-1">● Kelas : XI PPLG A</p>
      <p class="text-[11px] text-gray-600">📍 Jurusan : PPLG</p>
    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>