<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMK Negeri 4 Tasikmalaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#D8B4FE] min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-[1100px] bg-[#EDE9FE] rounded-[30px] overflow-hidden flex shadow-2xl min-h-[600px]">
    <div class="w-1/2 p-8 flex flex-col items-center text-center">
        <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png?utm_source=id.wikipedia.org&utm_campaign=index&utm_content=original" class="w-28 h-28 bg-white rounded-full p-1">
        <h1 class="text-[38px] leading-[1.1] font-extrabold text-[#2E1065] mt-4">SMK Negeri 4<br>Tasikmalaya</h1>
        <div class="flex items-center gap-3 w-full mt-4">
            <div class="h-[3px] bg-[#7C3AED] flex-1"></div>
            <span class="bg-[#7C3AED] text-white font-bold text-xl px-8 py-1 rounded-full">PPLG</span>
            <div class="h-[3px] bg-[#7C3AED] flex-1"></div>
        </div>
        <p class="text-[#4C1D95] font-semibold text-[18px] mt-3">"Disiplin Hari Ini,<br>Prestasi Esok Nanti"</p>
        <img src="/anak-pplg.png" class="w-[320px] mt-auto">
    </div>
    <div class="w-1/2 p-8 flex items-center">
        <div class="bg-white w-full rounded-[25px] p-8 shadow-lg">
            <div class="text-center">
                <div class="text-[50px]">👥</div>
                <h2 class="text-[32px] font-extrabold text-[#2E1065]">Login Akun</h2>
                <p class="text-gray-500 text-[14px]">Masuk ke akun Anda untuk melanjutkan</p>
            </div>
            <form onsubmit="return cekLogin()" class="space-y-4 mt-6">
                <div class="flex items-center gap-3 border-2 border-purple-200 rounded-xl px-4 py-3">
                    <span class="text-xl">👤</span>
                    <input id="username" type="text" placeholder="Username" class="w-full outline-none text-[15px]" required>
                </div>
                <div class="flex items-center gap-3 border-2 border-purple-200 rounded-xl px-4 py-3">
                    <span class="text-xl">🔒</span>
                    <input id="password" type="password" placeholder="Password" class="w-full outline-none text-[15px]" required>
                </div>
                <button class="w-full bg-[#5B21B6] text-white font-bold text-lg py-3 rounded-xl">→ Login</button>
            </form>
            <div class="flex items-center gap-3 my-5"><div class="h-[1px] bg-gray-300 flex-1"></div><span class="text-[13px] text-purple-800 font-semibold">Belum punya akun?</span><div class="h-[1px] bg-gray-300 flex-1"></div></div>
            <div class="text-center"><a href="#" class="inline-flex items-center gap-2 border-2 border-purple-600 text-purple-800 px-6 py-2 rounded-full font-semibold text-[14px]">🎧 Hubungi Admin</a></div>
        </div>
    </div>
</div>
<script>
function cekLogin(){
    let u = document.getElementById('username').value;
    let p = document.getElementById('password').value;
    if(u === 'admin' && p === '12345'){ window.location.href = '/'; return false; }
    else { alert('Username atau password salah!'); return false; }
}
</script>
</body>
</html><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/login.blade.php ENDPATH**/ ?>