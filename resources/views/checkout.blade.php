<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | HeritageWorks</title>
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
        </div>
    </header>

    <main class="max-w-site mx-auto px-edge py-12">
        <h1 class="text-3xl font-serif text-espresso mb-8">Checkout</h1>

        @if($errors->any())
            <div class="bg-red-900/10 border border-red-800 text-red-800 text-sm px-4 py-3 mb-6 font-mono">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col md:flex-row gap-12">
            <!-- Form Data Customer -->
            <form action="{{ route('checkout.store') }}" method="POST" class="w-full md:w-1/2 flex flex-col gap-5">
                @csrf

                <div>
                    <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Nama Lengkap</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                           class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">
                </div>

                <div>
                    <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Email</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" required
                           class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">
                </div>

                <div>
                    <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">No. Telepon</label>
                    <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required
                           class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">
                </div>

                <div>
                    <label class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Alamat Pengiriman</label>
                    <textarea name="shipping_address" rows="4" required
                              class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 text-sm focus:outline-none focus:border-leather">{{ old('shipping_address') }}</textarea>
                </div>

                <button type="submit" class="bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-4 px-8 w-full transition mt-4">
                    Buat Pesanan
                </button>
            </form>

            <!-- Ringkasan Order -->
            <div class="w-full md:w-1/2">
                <div class="border border-espresso/10 bg-parchment-dim p-6">
                    <h3 class="font-serif text-lg mb-6">Ringkasan Pesanan</h3>

                    @foreach($cart as $item)
                    <div class="flex justify-between text-sm mb-3 pb-3 border-b border-espresso/10">
                        <div>
                            <p class="text-espresso">{{ $item['name'] }}</p>
                            <p class="text-stone-soft font-mono text-xs">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                        </div>
                        <span class="font-mono text-espresso">
                            Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                        </span>
                    </div>
                    @endforeach

                    <div class="flex justify-between text-lg font-serif mt-6 pt-4 border-t border-espresso/20">
                        <span>Total</span>
                        <span class="text-leather">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>