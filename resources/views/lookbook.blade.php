<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lookbook | HeritageWorks</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        espresso: '#F2EDE6',
                        parchment: '#1F2A44',
                        leather: '#B8975A',
                        brass: '#B8975A',
                        walnut: '#2C2C2C',
                        'parchment-dim': '#28344F',
                        'espresso-soft': '#3D5077',
                        'stone-soft': '#B7B2A9',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['Inter', '-apple-system', 'sans-serif'],
                        mono: ['"Space Mono"', 'monospace'],
                    },
                    maxWidth: { 'site': '1400px' },
                    spacing: { 'edge': '6vw' }
                }
            }
        }
    </script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500&family=Space+Mono:ital,wght@0,400;0,700&display=swap');
        
        .nav-link { position: relative; padding-bottom: 4px; }
        .nav-link::after {
            content: ''; position: absolute; left: 0; right: 100%; bottom: 0; 
            height: 1px; background: #B8975A; transition: right 0.5s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .nav-link:hover::after, .nav-link.active::after { right: 0; }
    </style>
</head>
<body class="bg-parchment text-espresso font-sans antialiased min-h-screen">

    <!-- Header & Navigasi -->
    <header class="sticky top-0 z-[100] bg-parchment border-b border-espresso/20">
        <div class="flex justify-between items-center px-edge py-2 max-w-site mx-auto font-mono text-[11px] tracking-[0.08em] uppercase text-leather">
            <div>EST. 2018 · BANDUNG</div>
            <div>Free Shipping on Orders Above Rp500,000</div>
        </div>

        <div class="flex justify-between items-center px-edge py-3 max-w-site mx-auto gap-8">
            <a href="/" class="flex-shrink-0">
                <img src="{{ asset('images/heritageworkslogo.png') }}" alt="HeritageWorks" class="h-10 w-auto object-contain scale-[2] md:scale-[2.5] origin-left -translate-y-3">
            </a>
            
            <nav class="hidden md:flex gap-8 text-[13px] tracking-[0.03em]">
                <a href="/" class="nav-link text-stone-soft hover:text-espresso transition">Collection</a>
                <a href="{{ route('lookbook') }}" class="nav-link active text-espresso font-medium">Lookbook</a>
                <a href="{{ route('archive') }}" class="nav-link text-stone-soft hover:text-espresso transition">Archive</a>
                <a href="{{ route('about') }}" class="nav-link text-stone-soft hover:text-espresso transition">About</a>
            </nav>

            <div class="flex items-center gap-6 text-[13px]">
                <a href="{{ route('cart.index') }}" class="text-stone-soft hover:text-espresso transition">Cart</a>

                @auth
                    <a href="{{ route('profile.index') }}" class="text-stone-soft hover:text-espresso transition">Hi, {{ Auth::user()->name }}</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-stone-soft hover:text-espresso transition">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-stone-soft hover:text-espresso transition">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <div class="relative w-full min-h-[45vh] flex items-end px-edge pb-12 bg-cover bg-center overflow-hidden" style="background-image: url('{{ asset('images/page-header-bg.jpg') }}');">
        <div class="absolute inset-0 bg-gradient-to-b from-[#1F2A44]/35 to-[#1F2A44]/85 z-0"></div>
        <div class="relative z-10 w-full max-w-site mx-auto">
            <div class="font-mono text-xs tracking-[0.05em] uppercase text-espresso/70 mb-4">
                <a href="/" class="hover:text-leather transition">Home</a> / Lookbook
            </div>
            <h1 class="text-4xl md:text-[56px] font-serif text-espresso leading-none">Lookbook</h1>
        </div>
    </div>

    <!-- Galeri Editorial -->
    <div class="max-w-site mx-auto px-edge py-16">
        <p class="text-stone-soft text-sm max-w-xl mb-12">
            Kurasi visual gaya HeritageWorks — inspirasi padu padan dari koleksi terbaru kami.
        </p>

        @if($images->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($images as $index => $lookbookImage)
                    <div class="bg-parchment-dim overflow-hidden border border-espresso/10 {{ $index % 5 === 0 ? 'md:row-span-2 aspect-[3/4]' : 'aspect-[4/3]' }}">
                        <img src="{{ asset('storage/' . $lookbookImage->image) }}"
                             alt="{{ $lookbookImage->caption ?? 'Lookbook HeritageWorks' }}"
                             class="w-full h-full object-cover">
                    </div>
                    @if($lookbookImage->caption)
                        <p class="hidden">{{ $lookbookImage->caption }}</p>
                    @endif
                @endforeach
            </div>
        @else
            <div class="py-16 text-center text-stone-soft font-mono text-sm border border-espresso/20">
                Belum ada foto lookbook yang ditambahkan.
            </div>
        @endif
    </div>

</body>
</html>