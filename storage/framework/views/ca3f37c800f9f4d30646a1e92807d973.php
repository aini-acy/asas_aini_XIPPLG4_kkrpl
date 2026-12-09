
<?php $__env->startSection('content'); ?>

<!-- HEADER UNGU -->
<div class="bg-gradient-to-r from-[#7C3AED] to-[#A78BFA] rounded-[20px] p-5 flex justify-between items-center text-white overflow-hidden">
    <div class="flex gap-5 items-center">
        <span class="text-[65px] leading-none">👤</span>
        <div class="border-l-2 border-white/50 pl-4">
            <h1 class="text-[30px] font-extrabold">Edit Profil</h1>
            <p class="text-[15px]">Perbarui informasi akun anda</p>
        </div>
    </div>
    <p class="text-right font-bold italic text-[14px] leading-tight hidden md:block">"SMK Negeri 4 Tasikmalaya<br>Unggul, Berkarakter, Berprestasi"</p>
</div>

<div class="flex gap-5 mt-4">
    <!-- KIRI - FOTO -->
    <div class="w-[320px] bg-white rounded-[20px] shadow-sm overflow-hidden shrink-0">
        <div class="bg-[#7C3AED] text-white px-4 py-2.5 flex gap-2 items-center w-fit rounded-br-[20px]"><span>📷</span><b>Foto Profil</b></div>
        <div class="p-5 flex flex-col items-center">
            <div class="relative">
                <img id="fotoPreview" src="https://i.pinimg.com/736x/10/1b/74/101b74c06e4585a953f6ee5e6435dcbe.jpg" class="w-[180px] h-[180px] object-cover rounded-full bg-[#DDD6FE]">
                <label class="absolute bottom-2 right-2 bg-[#7C3AED] text-white w-10 h-10 rounded-full flex items-center justify-center cursor-pointer text-[18px]">📷
                    <input type="file" class="hidden" onchange="document.getElementById('fotoPreview').src = URL.createObjectURL(this.files[0])">
                </label>
            </div>
            <label class="mt-4 bg-[#7C3AED] text-white px-5 py-2.5 rounded-full font-bold text-[14px] cursor-pointer">☁️ Ubah Foto
                <input type="file" class="hidden" onchange="document.getElementById('fotoPreview').src = URL.createObjectURL(this.files[0])">
            </label>
            <p class="text-[12px] text-gray-600 mt-3">Format: JPG, PNG. Maksimal 2MB</p>
        </div>
    </div>

    <!-- KANAN - FORM -->
    <form onsubmit="return simpanProfil()" class="flex-1 bg-white rounded-[20px] shadow-sm overflow-hidden">
        <div class="bg-[#7C3AED] text-white px-4 py-2.5 flex gap-2 items-center w-fit rounded-br-[20px]"><span>👤</span><b>Informasi Akun</b></div>
        <div class="p-6 space-y-4">
            <div class="flex items-center gap-4">
                <label class="w-[130px] flex gap-3 items-center font-bold text-[#4C1D95]"><span>👤</span> Nama</label>
                <input id="nama" value="Admin" class="flex-1 border border-purple-200 rounded-lg px-4 py-2.5 text-[14px] outline-none focus:border-purple-500" required>
            </div>
            <div class="flex items-center gap-4">
                <label class="w-[130px] flex gap-3 items-center font-bold text-[#4C1D95]"><span>✉️</span> Email</label>
                <input value="admin@smkn4-tasikmalaya.sch.id" class="flex-1 border border-purple-200 rounded-lg px-4 py-2.5 text-[14px] outline-none focus:border-purple-500">
            </div>
            <div class="flex items-center gap-4">
                <label class="w-[130px] flex gap-3 items-center font-bold text-[#4C1D95]"><span>📞</span> No. Telepon</label>
                <input value="0812-3456-7890" class="flex-1 border border-purple-200 rounded-lg px-4 py-2.5 text-[14px] outline-none focus:border-purple-500">
            </div>
            <div class="flex items-center gap-4">
                <label class="w-[130px] flex gap-3 items-center font-bold text-[#4C1D95]"><span>💼</span> Jurusan</label>
                <select class="flex-1 border border-purple-200 rounded-lg px-4 py-2.5 text-[14px] outline-none bg-white">
                    <option>PPLG</option>
                    <option>TJKT</option>
                    <option>TKR</option>
                    <option>TOI</option>
                    <option>DKV</option>
                </select>
            </div>
            <div class="flex gap-3 justify-end pt-2">
                <button type="reset" class="border border-purple-200 text-[#4C1D95] px-6 py-2.5 rounded-full font-bold text-[14px]">🔄 Reset</button>
                <button class="bg-[#7C3AED] text-white px-6 py-2.5 rounded-full font-bold text-[14px]">💾 Simpan Perubahan</button>
            </div>
        </div>
    </form>
</div>

<!-- FOOTER UNGU -->
<div class="bg-[#7C3AED] text-white rounded-[15px] mt-4 px-4 py-2.5 flex gap-2 items-center text-[13px] font-semibold">
    <span>🏠</span> SMK Negeri 4 Tasikmalaya &nbsp;|&nbsp; PPLG © 2025
</div>

<script>
function simpanProfil(){
    alert('Profil ' + document.getElementById('nama').value + ' berhasil disimpan!');
    window.location.href = '/profil';
    return false;
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/edit-profil.blade.php ENDPATH**/ ?>