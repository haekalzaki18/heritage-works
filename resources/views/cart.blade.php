<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang | HeritageWorks</title>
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
    </style>
</head>
<body class="bg-parchment text-espresso font-sans antialiased min-h-screen">

    <header class="sticky top-0 z-[100] bg-parchment border-b border-espresso/20">
        <div class="flex justify-between items-center px-edge py-3 max-w-site mx-auto gap-8">
            <a href="/" class="flex-shrink-0">
                <img src="{{ asset('images/heritageworkslogo.png') }}" alt="HeritageWorks" class="h-10 w-auto object-contain scale-[2] md:scale-[2.5] origin-left -translate-y-3">
            </a>
            <nav class="hidden md:flex gap-8 text-[13px] tracking-[0.03em]">
                <a href="/" class="text-stone-soft hover:text-espresso transition">Collection</a>
            </nav>
        </div>
    </header>

    <main class="max-w-site mx-auto px-edge py-12">
        <h1 class="text-3xl font-serif text-espresso mb-8">Keranjang Belanja</h1>

        @if(session('success'))
            <div class="bg-leather/10 border border-leather text-leather text-sm px-4 py-3 mb-6 font-mono">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-900/10 border border-red-800 text-red-800 text-sm px-4 py-3 mb-6 font-mono">
                {{ session('error') }}
            </div>
        @endif

        @if(empty($cart))
            <div class="text-center py-20">
                <p class="text-stone-soft mb-6">Keranjang Anda masih kosong.</p>
                <a href="/" class="inline-block bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-3 px-8 transition">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="flex flex-col gap-4 mb-8">
                @foreach($cart as $item)
                <div class="flex items-center gap-6 border border-espresso/10 bg-parchment-dim p-4">
                    <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : '' }}"
                         class="w-20 h-24 object-cover bg-parchment-dim border border-espresso/10">

                    <div class="flex-1">
                        <h3 class="font-serif text-lg text-espresso">{{ $item['name'] }}</h3>
                        <p class="text-xs text-stone-soft font-mono uppercase mt-1">Ukuran: {{ $item['size'] }}</p>
                        <p class="text-leather font-mono text-sm mt-2">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                    </div>

                    <form action="{{ route('cart.update', $item['variant_id']) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                               class="w-16 bg-parchment border border-espresso/20 text-espresso px-2 py-2 font-mono text-sm text-center focus:outline-none focus:border-leather">
                        <button type="submit" class="font-mono text-[11px] uppercase text-leather hover:underline">Update</button>
                    </form>

                    <div class="font-mono text-sm text-espresso w-28 text-right">
                        Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                    </div>

                    <form action="{{ route('cart.remove', $item['variant_id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-800 hover:underline font-mono text-[11px] uppercase">Hapus</button>
                    </form>
                </div>
                @endforeach
            </div>

            <div class="flex justify-end">
                <div class="w-full md:w-1/3 border-t border-espresso/20 pt-6">
                    <div class="flex justify-between text-lg font-serif mb-6">
                        <span>Total</span>
                        <span class="text-leather">
                            Rp {{ number_format(collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']), 0, ',', '.') }}
                        </span>
                    </div>
                    <a href="{{ route('checkout.create') }}"
                       class="block text-center bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-4 px-8 w-full transition">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>
        @endif
    </main>
</body>
</html>