
<?php $__env->startSection('content'); ?>

<!-- HEADER UNGU -->
<div class="bg-gradient-to-r from-[#7C3AED] to-[#A78BFA] rounded-[20px] p-5 flex justify-between items-center text-white">
    <div class="flex gap-4 items-center">
        <span class="text-[50px]">👥</span>
        <div class="border-l-2 border-white/50 pl-4">
            <h1 class="text-[28px] font-extrabold">Tambah Data Guru</h1>
            <p class="text-[14px]">Masukkan data guru dengan lengkap dan benar</p>
        </div>
    </div>
    <p class="text-right font-bold italic text-[14px] leading-tight hidden md:block">"Bersama Guru Hebat,<br>Mewujudkan Pendidikan Berkualitas"</p>
</div>

<!-- FORM -->
<div class="bg-white rounded-[20px] shadow-sm mt-4 overflow-hidden flex">
    <!-- GAMBAR KIRI -->
    <div class="w-[35%] bg-[#F5F3FF] p-5 flex items-center justify-center hidden md:flex">
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&q=80" class="w-full h-[350px] object-cover rounded-[15px]">
    </div>

    <!-- FORM KANAN -->
    <form onsubmit="return simpanGuru()" class="flex-1 p-6 space-y-5">
        <!-- NAMA -->
        <div class="flex items-center gap-4">
            <label class="w-[150px] flex gap-2 items-center font-bold text-[#4C1D95] text-[15px]"><span>👤</span> Nama Guru</label>
            <input id="nama" type="text" placeholder="Masukkan nama guru..." class="flex-1 border border-purple-200 rounded-lg px-4 py-2.5 text-[14px] outline-none focus:border-purple-500" required>
        </div>

        <!-- FOTO -->
        <div class="flex items-center gap-4">
            <label class="w-[150px] flex gap-2 items-center font-bold text-[#4C1D95] text-[15px]"><span>🖼️</span> Foto Guru</label>
            <label class="flex-1 flex items-center bg-[#F5F3FF] border border-purple-100 rounded-lg p-1.5 cursor-pointer">
                <span class="bg-[#7C3AED] text-white px-4 py-1.5 rounded-lg text-[13px]">🖼️ Pilih Foto...</span>
                <span id="namaFile" class="text-[13px] text-gray-500 ml-3">Tidak ada file yang dipilih</span>
                <input type="file" class="hidden" onchange="document.getElementById('namaFile').innerText = this.files[0].name">
            </label>
        </div>

        <!-- MAPEL -->
        <div class="flex items-center gap-4">
            <label class="w-[150px] flex gap-2 items-center font-bold text-[#4C1D95] text-[15px]"><span>📖</span> Mata Pelajaran</label>
            <select id="mapel" class="flex-1 border border-purple-200 rounded-lg px-4 py-2.5 text-[14px] outline-none bg-white" required>
                <option value="">Pilih mata pelajaran...</option>
                <option>Pemrograman Dasar</option>
                <option>Basis Data</option>
                <option>Pengembangan Game</option>
                <option>Pemrograman Web</option>
                <option>Pemrograman Mobile</option>
            </select>
        </div>

        <!-- STATUS -->
        <div class="flex items-center gap-4">
            <label class="w-[150px] flex gap-2 items-center font-bold text-[#4C1D95] text-[15px]"><span>📋</span> Status</label>
            <div class="flex gap-6 text-[14px] font-semibold text-[#2E1065]">
                <label class="flex items-center gap-2"><input type="radio" name="status" checked class="w-4 h-4 accent-purple-700"> Aktif</label>
                <label class="flex items-center gap-2"><input type="radio" name="status" class="w-4 h-4 accent-purple-700"> Tidak Aktif</label>
            </div>
        </div>

        <!-- TOMBOL -->
        <div class="flex gap-3 justify-end pt-2">
            <button type="reset" class="border border-purple-200 text-[#4C1D95] px-8 py-2.5 rounded-xl font-bold text-[14px]">🔄 Reset</button>
            <button class="bg-[#7C3AED] text-white px-8 py-2.5 rounded-xl font-bold text-[14px]">💾 Simpan Data</button>
        </div>
    </form>
</div>

<script>
function simpanGuru(){
    let nama = document.getElementById('nama').value;
    let mapel = document.getElementById('mapel').value;
    alert('Data guru ' + nama + ' (' + mapel + ') berhasil disimpan!');
    window.location.href = '/guru';
    return false;
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/tambah-guru.blade.php ENDPATH**/ ?>