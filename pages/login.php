<?php
// pages/login.php - Login Page
require_once '../includes/header.php';

// Redirect if already logged in
if ($isLoggedIn) {
    header('Location: /');
    exit;
}
?>

<section class="min-h-[80vh] flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-play text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold">LYDEX TV</h1>
            <p class="text-gray-400 mt-2">تسجيل الدخول إلى حسابك</p>
        </div>

        <!-- Login Form -->
        <div class="glass rounded-3xl p-8">
            <form id="loginForm" onsubmit="handleLogin(event)">
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">اسم المستخدم</label>
                    <div class="relative">
                        <i class="fas fa-user absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="username" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pr-12 pl-4 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 transition"
                               placeholder="أدخل اسم المستخدم من Xtream">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">كلمة المرور</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" id="password" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl py-3 pr-12 pl-4 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 transition"
                               placeholder="أدخل كلمة المرور">
                        <button type="button" onclick="togglePassword()" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="remember" class="w-4 h-4 rounded border-white/20 bg-white/5">
                        <span class="text-sm text-gray-400">تذكرني</span>
                    </label>
                </div>

                <button type="submit" id="loginBtn"
                        class="w-full bg-gradient-to-r from-purple-600 to-pink-600 py-4 rounded-xl font-bold text-lg hover:opacity-90 transition flex items-center justify-center gap-2">
                    <span>تسجيل الدخول</span>
                    <i class="fas fa-arrow-left"></i>
                </button>
            </form>

            <div id="errorMsg" class="mt-4 p-4 bg-red-600/20 border border-red-600/30 rounded-xl text-red-400 text-sm hidden"></div>

            <div class="mt-6 text-center">
                <p class="text-gray-400 text-sm">
                    🔒 مؤمن بواسطة Xtream Codes API
                </p>
            </div>
        </div>
    </div>
</section>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

async function handleLogin(e) {
    e.preventDefault();

    const btn = document.getElementById('loginBtn');
    const errorMsg = document.getElementById('errorMsg');
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التحقق...';
    errorMsg.classList.add('hidden');

    try {
        const formData = new FormData();
        formData.append('username', username);
        formData.append('password', password);

        const res = await fetch('/api/auth.php?action=login', {
            method: 'POST',
            body: formData
        });

        const data = await res.json();

        if (data.success) {
            btn.innerHTML = '<i class="fas fa-check"></i> تم التسجيل!';
            btn.classList.replace('from-purple-600', 'from-green-600');
            setTimeout(() => {
                window.location.href = '/';
            }, 1000);
        } else {
            errorMsg.textContent = data.error || 'خطأ في تسجيل الدخول';
            errorMsg.classList.remove('hidden');
            btn.disabled = false;
            btn.innerHTML = '<span>تسجيل الدخول</span><i class="fas fa-arrow-left"></i>';
        }
    } catch (error) {
        errorMsg.textContent = 'خطأ في الاتصال بالخادم';
        errorMsg.classList.remove('hidden');
        btn.disabled = false;
        btn.innerHTML = '<span>تسجيل الدخول</span><i class="fas fa-arrow-left"></i>';
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>