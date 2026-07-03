<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | HeritageWorks</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        espresso: '#F2EDE6',
                        parchment: '#1F2A44',
                        leather: '#B8975A',
                        'parchment-dim': '#28344F',
                        'stone-soft': '#B7B2A9',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['Inter', '-apple-system', 'sans-serif'],
                        mono: ['"Space Mono"', 'monospace'],
                    },
                    maxWidth: { 'site': '1400px' },
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500&family=Space+Mono:ital,wght@0,400;0,700&display=swap');
    </style>
</head>
<body class="bg-parchment text-espresso font-sans antialiased min-h-screen flex items-center justify-center px-6">

    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="/"><img src="{{ asset('images/heritageworkslogo.png') }}" alt="HeritageWorks" class="h-20 mx-auto mb-6"></a>
            <h1 class="text-2xl font-serif">Buat Akun Baru</h1>
        </div>

        @if($errors->any())
            <div class="bg-red-900/10 border border-red-800 text-red-800 text-sm px-4 py-3 mb-6 font-mono">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-5">
            @csrf

            <div>
                <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">
            </div>

            <div>
                <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">
            </div>

            <div>
                <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">
            </div>

            <div>
                <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">
            </div>

            <button type="submit" class="bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-4 px-8 w-full transition mt-2">
                Daftar
            </button>
        </form>

        <p class="text-center text-stone-soft text-sm mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-leather hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>