<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - {{ $appName ?? config('app.name') }}</title>
    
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
                            50: '#f0f4ff', 100: '#d9e2ff', 200: '#bacaff', 300: '#8da6ff',
                            400: '#5977ff', 500: '#2e45ff', 600: '#1a27eb', 700: '#141cc4',
                            800: '#151b9e', 900: '#161d7e', 950: '#0d0f4a',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-50 min-h-screen flex items-center justify-center p-6 font-sans">
    
    <div class="w-full max-w-lg">
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-brand-900/10 p-8 sm:p-12 border border-white">
            <div class="text-center mb-8">
                @if(isset($logo) && $logo)
                    <img src="{{ $logo }}" alt="Logo" class="h-20 mx-auto mb-6 object-contain">
                @else
                    <div class="w-16 h-16 bg-brand-600 rounded-2xl flex items-center justify-center shadow-lg shadow-brand-500/30 mx-auto mb-6 transform -rotate-6">
                        <i class="fas fa-warehouse text-white text-3xl"></i>
                    </div>
                @endif
                <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tight mb-2">Daftar Admin</h1>
                <p class="text-slate-400 font-medium">Buat akun untuk mengakses {{ $appName ?? 'GA Inventaris System' }}</p>
            </div>

            <form id="registerForm" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required autocomplete="name"
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 font-bold focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all placeholder:font-medium placeholder:text-slate-300"
                        placeholder="Nama Lengkap">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" required autocomplete="email"
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 font-bold focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all placeholder:font-medium placeholder:text-slate-300"
                        placeholder="nama@perusahaan.com">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="passwordInput" name="password" required autocomplete="new-password"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 font-bold focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all placeholder:font-medium placeholder:text-slate-300 pr-12"
                            placeholder="••••••••">
                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-600 transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" id="passwordConfirmInput" name="password_confirmation" required autocomplete="new-password"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 font-bold focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all placeholder:font-medium placeholder:text-slate-300 pr-12"
                            placeholder="••••••••">
                        <button type="button" id="togglePasswordConfirm" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-brand-600 transition-colors">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" id="registerBtn"
                    class="w-full py-4 bg-brand-600 hover:bg-brand-700 text-white rounded-2xl font-bold tracking-wide shadow-xl shadow-brand-600/30 transition-all active:scale-[0.98] mt-2">
                    DAFTAR SEKARANG
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-slate-500 text-sm font-medium">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-brand-600 font-bold hover:underline">Masuk disini</a>
                </p>
            </div>
        </div>
        
        <p class="text-center mt-8 text-xs font-bold text-brand-300 uppercase tracking-widest">
            © {{ date('Y') }} {{ $appName ?? 'PT. Cipta Kridatama' }} &bull; Site BIB
        </p>
    </div>

    <script>
        // Toggle Password Visibility
        function setupToggle(toggleId, inputId) {
            const toggleBtn = document.querySelector(toggleId);
            const inputField = document.querySelector(inputId);
            
            toggleBtn.addEventListener('click', function (e) {
                const type = inputField.getAttribute('type') === 'password' ? 'text' : 'password';
                inputField.setAttribute('type', type);
                
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }

        setupToggle('#togglePassword', '#passwordInput');
        setupToggle('#togglePasswordConfirm', '#passwordConfirmInput');

        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const registerBtn = document.getElementById('registerBtn');
            const originalText = registerBtn.innerHTML;
            
            registerBtn.disabled = true;
            registerBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i> LOADING...';
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("register.post") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registrasi Berhasil!',
                        text: 'Mengalihkan ke dashboard...',
                        showConfirmButton: false,
                        timer: 1500,
                        background: '#fff',
                        color: '#1e293b',
                        iconColor: '#2e45ff'
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    let errorMessage = data.message;
                    if (data.errors) {
                        errorMessage = Object.values(data.errors).flat().join('\n');
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Daftar',
                        text: errorMessage,
                        confirmButtonColor: '#2e45ff',
                        confirmButtonText: 'Coba Lagi'
                    });
                    registerBtn.disabled = false;
                    registerBtn.innerHTML = originalText;
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: 'Silakan coba lagi beberapa saat lagi.',
                    confirmButtonColor: '#2e45ff'
                });
                registerBtn.disabled = false;
                registerBtn.innerHTML = originalText;
            }
        });
    </script>
</body>
</html>
