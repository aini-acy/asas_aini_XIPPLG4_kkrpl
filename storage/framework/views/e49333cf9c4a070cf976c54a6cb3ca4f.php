<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK PPLG</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#D8B4FE] p-3">
<div class="flex bg-[#F3EFFF] rounded-[25px] overflow-hidden min-h-[96vh] shadow-2xl">

    <!-- SIDEBAR -->
    <div class="w-[220px] bg-[#7C3AED] text-white p-4 flex flex-col shrink-0">
        <div class="text-center">
            <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png?utm_source=id.wikipedia.org&utm_campaign=index&utm_content=original" class="w-12 h-12 mx-auto bg-white rounded-full p-1">
            <p class="font-bold text-[12px] mt-2 leading-tight">SMK Negeri 4<br>Tasikmalaya</p>
            <p class="font-bold">PPLG</p>
        </div>
        <p class="text-[11px] text-purple-300 mt-6 mb-2 px-2">Profil</p>
        <nav class="space-y-1 text-[13px] flex-1">
            <a href="/" class="flex gap-2 items-center px-3 py-2.5 rounded-full bg-white text-purple-800 font-bold">🏠 Beranda</a>
            <a href="/guru" class="flex gap-2 items-center px-3 py-2.5 rounded-full hover:bg-purple-600">👥 Data PPLG</a>
            <a href="/profil" class="flex gap-2 items-center px-3 py-2.5 rounded-full hover:bg-purple-600">👤 Profil</a>
        </nav>
        <a href="/login" onclick="return confirm('Yakin mau logout?')" class="flex gap-2 items-center px-3 py-2.5 rounded-full hover:bg-purple-600 text-[13px]">↩️ Logout</a>
    </div>

    <!-- KANAN -->
    <div class="flex-1 flex flex-col">
        <div class="flex justify-between items-center px-6 py-3">
            <span class="text-2xl">☰</span>
            <div class="flex items-center gap-4"><span class="text-xl">🔔</span><span class="w-8 h-8 bg-purple-300 rounded-full flex items-center justify-center">👤</span><b class="text-sm">Admin ⌄</b></div>
        </div>
        <div class="px-6 pb-4 flex-1"><?php echo $__env->yieldContent('content'); ?></div>
        <div class="bg-[#7C3AED] text-white text-[11px] px-6 py-2 flex gap-2"><span>🏠 SMK Negeri 4 Tasikmalaya</span><span>|</span><span>PPLG © 2025</span></div>
    </div>
</div>
</body>
</html><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/layout.blade.php ENDPATH**/ ?>