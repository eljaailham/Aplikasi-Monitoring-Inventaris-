<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ $appName ?? config('app.name') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#f0f4ff',
                            500: '#2e45ff',
                            600: '#1a27eb',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="min-h-screen flex items-center justify-center p-6 font-sans relative overflow-hidden">

    <!-- ================= BACKGROUND BLUR ================= -->
    <div class="fixed inset-0 -z-10">
        <img src="{{ asset('images/bg-login.jpg') }}"
             class="w-full h-full object-cover blur-md brightness-75 scale-110">
    </div>
    <!-- =================================================== -->

    <div class="w-full max-w-lg">

        <div class="bg-white/95 backdrop-blur-sm rounded-[2.5rem] shadow-2xl p-8 sm:p-12">

            <!-- ================= LOGO ================= -->
            <div class="text-center mb-8">
                <img src="{{ asset('images/logo-ck.png') }}"
                     alt="Cipta Kridatama"
                     class="h-24 mx-auto mb-4 object-contain drop-shadow-lg">

                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight">
                    Selamat Datang
                </h1>
                <p class="text-slate-400 font-medium mt-1">
                    Masuk untuk mengakses {{ $appName ?? 'GA Inventaris System' }}
                </p>
            </div>
            <!-- ======================================== -->

            <form id="loginForm" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-2">
                        Email Address
                    </label>
                    <input type="email" name="email" required
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl font-semibold focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10"
                        placeholder="nama@perusahaan.com">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" id="passwordInput" name="password" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl pr-12 font-semibold">

                        <button type="button" id="togglePassword"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" id="loginBtn"
                    class="w-full py-4 bg-brand-600 hover:bg-brand-500 text-white rounded-2xl font-bold shadow-lg transition">
                    MASUK SEKARANG
                </button>
            </form>
        </div>

        <p class="text-center mt-8 text-xs font-bold text-white drop-shadow">
            © {{ date('Y') }} PT. Cipta Kridatama • Site BIB
        </p>
    </div>

<script>
const togglePassword = document.querySelector('#togglePassword');
const passwordInput = document.querySelector('#passwordInput');

togglePassword.addEventListener('click', function () {
    const type = passwordInput.type === 'password' ? 'text' : 'password';
    passwordInput.type = type;

    this.querySelector('i').classList.toggle('fa-eye');
    this.querySelector('i').classList.toggle('fa-eye-slash');
});

document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const btn = document.getElementById('loginBtn');
    btn.disabled = true;
    btn.innerHTML = 'Loading...';

    const formData = new FormData(this);

    const response = await fetch('{{ route("login.post") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: formData
    });

    const data = await response.json();

    if (data.success) {
        window.location.href = data.redirect;
    } else {
        alert(data.message);
        btn.disabled = false;
        btn.innerHTML = 'MASUK SEKARANG';
    }
});
</script>

</body>
</html>
