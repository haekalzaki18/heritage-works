<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist | HeritageWorks</title>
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
                    spacing: { 'edge': '6vw' }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500&family=Space+Mono:ital,wght@0,400;0,700&display=swap');
    </style>
</head>
<body class="bg-parchment text-espresso font-sans antialiased min-h-screen">

    <header class="sticky top-0 z-[100] bg-parchment border-b border-espresso/20">
        <div class="flex justify-between items-center px-edge py-3 max-w-site mx-auto gap-8">
            <a href="/" class="flex-shrink-0">
                <img src="{{ asset('images/heritageworkslogo.png') }}" alt="HeritageWorks" class="h-10 w-auto object-contain scale-[2] md:scale-[2.5] origin-left -translate-y-3">
            </a>
            <a href="/" class="text-stone-soft hover:text-espresso transition text-sm">&larr; Kembali ke Katalog</a>
        </div>
    </header>

    <main class="max-w-site mx-auto px-edge py-12">
        <h1 class="text-3xl font-serif text-espresso mb-8">Wishlist Saya</h1>

        @if(session('success'))
            <div class="bg-leather/10 border border-leather text-leather text-sm px-4 py-3 mb-8 font-mono">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 gap-x-6">
            @forelse($products as $product)
                <div class="group relative">
                    <a href="{{ route('product.detail', $product->slug) }}" class="cursor-pointer block">
                        <div class="bg-parchment-dim aspect-[3/4] relative overflow-hidden mb-4 border border-espresso/10">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-espresso-soft text-[11px] font-mono">No Image</div>
                            @endif
                        </div>
                        <h3 class="text-base font-serif mb-1 text-espresso group-hover:text-leather transition">{{ $product->name }}</h3>
                        <p class="text-[13px] font-sans text-stone-soft">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </a>

                    <form action="{{ route('wishlist.toggle', $product->slug) }}" method="POST" class="absolute top-4 right-4 z-20">
                        @csrf
                        <button type="submit" class="w-8 h-8 flex items-center justify-center bg-parchment/90 border border-espresso/20 rounded-full hover:border-leather transition">
                            <span class="text-leather text-base leading-none">&#9829;</span>
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-full py-16 text-center text-stone-soft font-mono text-sm border border-espresso/20">
                    Wishlist kamu masih kosong. Yuk jelajahi koleksi kami!
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>