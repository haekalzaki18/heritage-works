<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya | HeritageWorks</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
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
        [x-cloak] { display: none !important; }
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
                <a href="{{ route('lookbook') }}" class="nav-link text-stone-soft hover:text-espresso transition">Lookbook</a>
                <a href="{{ route('archive') }}" class="nav-link text-stone-soft hover:text-espresso transition">Archive</a>
                <a href="{{ route('about') }}" class="nav-link text-stone-soft hover:text-espresso transition">About</a>
            </nav>

            <div class="flex items-center gap-6 text-[13px]">
                <a href="{{ route('cart.index') }}" class="text-stone-soft hover:text-espresso transition">Cart</a>
                <span class="text-espresso">Hi, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-stone-soft hover:text-espresso transition">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Breadcrumb -->
    <div class="max-w-site mx-auto px-edge pt-8 font-mono text-xs tracking-[0.05em] uppercase text-espresso/60">
        <a href="/" class="hover:text-leather transition">Home</a> / 
        <span class="text-espresso">Akun Saya</span>
    </div>

    @if(session('success'))
        <div class="max-w-site mx-auto px-edge mt-6">
            <div class="bg-leather/10 border border-leather text-leather text-sm px-4 py-3 font-mono">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if($errors->any())
        <div class="max-w-site mx-auto px-edge mt-6">
            <div class="bg-red-900/10 border border-red-800 text-red-800 text-sm px-4 py-3 font-mono">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Dashboard -->
    <main class="max-w-site mx-auto px-edge py-12" x-data="{ tab: 'account' }">
        <h1 class="text-3xl font-serif text-espresso mb-10">Akun Saya</h1>

        <div class="flex flex-col md:flex-row gap-12">

            <!-- SIDEBAR -->
            <aside class="w-full md:w-64 shrink-0">
                <nav class="flex md:flex-col gap-2 overflow-x-auto">
                    <button @click="tab = 'account'"
                        :class="tab === 'account' ? 'border-leather bg-leather text-parchment' : 'border-espresso/20 bg-parchment-dim text-espresso hover:border-leather'"
                        class="border px-4 py-3 font-mono text-xs uppercase tracking-widest text-left transition whitespace-nowrap">
                        Info Akun
                    </button>
                    <button @click="tab = 'orders'"
                        :class="tab === 'orders' ? 'border-leather bg-leather text-parchment' : 'border-espresso/20 bg-parchment-dim text-espresso hover:border-leather'"
                        class="border px-4 py-3 font-mono text-xs uppercase tracking-widest text-left transition whitespace-nowrap">
                        Riwayat Pesanan
                    </button>
                    <button @click="tab = 'reviews'"
                        :class="tab === 'reviews' ? 'border-leather bg-leather text-parchment' : 'border-espresso/20 bg-parchment-dim text-espresso hover:border-leather'"
                        class="border px-4 py-3 font-mono text-xs uppercase tracking-widest text-left transition whitespace-nowrap">
                        Ulasan Saya
                    </button>
                    <button @click="tab = 'addresses'"
                        :class="tab === 'addresses' ? 'border-leather bg-leather text-parchment' : 'border-espresso/20 bg-parchment-dim text-espresso hover:border-leather'"
                        class="border px-4 py-3 font-mono text-xs uppercase tracking-widest text-left transition whitespace-nowrap">
                        Alamat Pengiriman
                    </button>
                </nav>
            </aside>

            <!-- CONTENT -->
            <div class="flex-1 min-w-0">

                <!-- TAB: INFO AKUN -->
                <div x-show="tab === 'account'" x-cloak class="flex flex-col gap-10">
                    <div>
                        <h2 class="text-xl font-serif text-espresso mb-6">Informasi Akun</h2>
                        <form action="{{ route('profile.update') }}" method="POST" class="flex flex-col gap-4 max-w-md">
                            @csrf
                            @method('PUT')
                            <div>
                                <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Nama</span>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                    class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                            </div>
                            <div>
                                <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Email</span>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                    class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                            </div>
                            <button type="submit"
                                class="bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-3 px-6 w-fit transition duration-300">
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    <div class="border-t border-espresso/10 pt-10">
                        <h2 class="text-xl font-serif text-espresso mb-6">Ubah Password</h2>
                        <form action="{{ route('profile.password') }}" method="POST" class="flex flex-col gap-4 max-w-md">
                            @csrf
                            @method('PUT')
                            <div>
                                <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Password Saat Ini</span>
                                <input type="password" name="current_password"
                                    class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                            </div>
                            <div>
                                <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Password Baru</span>
                                <input type="password" name="password"
                                    class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                            </div>
                            <div>
                                <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Konfirmasi Password Baru</span>
                                <input type="password" name="password_confirmation"
                                    class="w-full bg-parchment-dim border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                            </div>
                            <button type="submit"
                                class="bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-3 px-6 w-fit transition duration-300">
                                Ubah Password
                            </button>
                        </form>
                    </div>
                </div>

                <!-- TAB: RIWAYAT PESANAN -->
                <div x-show="tab === 'orders'" x-cloak>
                    <h2 class="text-xl font-serif text-espresso mb-6">Riwayat Pesanan</h2>

                    @forelse($orders as $order)
                        @php
                            $stepOrder = ['pending', 'paid', 'shipped', 'completed'];
                            $stepLabels = ['Pending', 'Dibayar', 'Dikirim', 'Selesai'];
                            $currentIndex = array_search($order->status, $stepOrder);
                        @endphp
                        <div class="border border-espresso/10 bg-parchment-dim mb-4">
                            <div class="flex flex-wrap justify-between items-center gap-2 px-6 py-4 border-b border-espresso/10">
                                <div>
                                    <div class="font-mono text-xs text-espresso/50 uppercase tracking-widest">Order #{{ $order->id }}</div>
                                    <div class="text-sm text-stone-soft">{{ $order->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                <span class="font-mono text-[11px] uppercase tracking-widest px-3 py-1 border
                                    {{ $order->status === 'paid' ? 'border-leather text-leather' :
                                       ($order->status === 'shipped' ? 'border-espresso text-espresso' :
                                       ($order->status === 'completed' ? 'border-green-700 text-green-700' :
                                       ($order->status === 'cancelled' ? 'border-red-800 text-red-800' : 'border-stone-soft text-stone-soft'))) }}">
                                    {{ \App\Models\Order::STATUSES[$order->status] ?? $order->status }}
                                </span>
                            </div>

                            <div class="px-6 py-4 flex flex-col gap-2">
                                @foreach($order->items as $item)
                                    <div class="flex justify-between text-sm text-stone-soft">
                                        <span>
                                            {{ $item->productVariant->product->name ?? 'Produk telah dihapus' }}
                                            @if($item->productVariant?->size)
                                                ({{ $item->productVariant->size }})
                                            @endif
                                            × {{ $item->quantity }}
                                        </span>
                                        <span>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <!-- ORDER TRACKER / STEPPER -->
                            @if($order->status === 'cancelled')
                                <div class="px-6 py-4 border-t border-espresso/10">
                                    <div class="flex items-center gap-2 text-red-800 font-mono text-xs uppercase tracking-widest">
                                        <span>&#10005;</span> Pesanan Dibatalkan
                                    </div>
                                </div>
                            @else
                                <div class="px-6 py-6 border-t border-espresso/10">
                                    <div class="flex items-start">
                                        @foreach($stepLabels as $index => $label)
                                            <div class="flex items-center {{ $index < count($stepLabels) - 1 ? 'flex-1' : '' }}">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-mono font-bold shrink-0
                                                        {{ $currentIndex !== false && $index <= $currentIndex ? 'bg-leather text-parchment' : 'bg-espresso/10 text-espresso/40' }}">
                                                        {{ $index + 1 }}
                                                    </div>
                                                    <span class="text-[10px] font-mono uppercase tracking-widest mt-2 whitespace-nowrap
                                                        {{ $currentIndex !== false && $index <= $currentIndex ? 'text-espresso' : 'text-espresso/40' }}">
                                                        {{ $label }}
                                                    </span>
                                                </div>
                                                @if($index < count($stepLabels) - 1)
                                                    <div class="flex-1 h-[2px] mx-2 mb-5
                                                        {{ $currentIndex !== false && $index < $currentIndex ? 'bg-leather' : 'bg-espresso/10' }}"></div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="px-6 py-4 border-t border-espresso/10 flex justify-between items-center">
                                <span class="font-mono text-[11px] text-espresso/50 uppercase tracking-widest">Total</span>
                                <span class="text-leather font-sans text-lg">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-stone-soft text-sm py-6">Belum ada pesanan.</div>
                    @endforelse
                </div>

                <!-- TAB: ULASAN SAYA -->
                <div x-show="tab === 'reviews'" x-cloak>
                    <h2 class="text-xl font-serif text-espresso mb-6">Ulasan Saya</h2>

                    @forelse($reviews as $review)
                        <div class="border-b border-espresso/10 py-6 first:pt-0">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-sans text-sm font-medium text-espresso">
                                    {{ $review->product->name ?? 'Produk telah dihapus' }}
                                </span>
                                <span class="text-stone-soft text-xs font-mono">
                                    {{ $review->created_at->format('d M Y') }}
                                </span>
                            </div>
                            <div class="flex text-leather text-sm mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <span>&#9733;</span>
                                    @else
                                        <span class="text-espresso/20">&#9733;</span>
                                    @endif
                                @endfor
                            </div>
                            <p class="text-stone-soft text-sm leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <div class="text-stone-soft text-sm py-6">Anda belum memberikan ulasan apapun.</div>
                    @endforelse
                </div>

                <!-- TAB: ALAMAT PENGIRIMAN -->
                <div x-show="tab === 'addresses'" x-cloak x-data="{ showForm: false }">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-serif text-espresso">Alamat Pengiriman</h2>
                        <button @click="showForm = !showForm"
                            class="bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-2 px-4 transition duration-300">
                            <span x-text="showForm ? 'Tutup' : '+ Tambah Alamat'"></span>
                        </button>
                    </div>

                    <!-- Form Tambah Alamat -->
                    <div x-show="showForm" x-cloak class="border border-espresso/10 bg-parchment-dim p-6 mb-8">
                        <form action="{{ route('profile.addresses.store') }}" method="POST" class="flex flex-col gap-4">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Label (opsional)</span>
                                    <input type="text" name="label" placeholder="Rumah, Kantor, dll"
                                        class="w-full bg-parchment border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                                </div>
                                <div>
                                    <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Nama Penerima</span>
                                    <input type="text" name="recipient_name"
                                        class="w-full bg-parchment border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                                </div>
                                <div>
                                    <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">No. Telepon</span>
                                    <input type="text" name="phone"
                                        class="w-full bg-parchment border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                                </div>
                                <div>
                                    <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Kota</span>
                                    <input type="text" name="city"
                                        class="w-full bg-parchment border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                                </div>
                                <div>
                                    <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Kode Pos</span>
                                    <input type="text" name="postal_code"
                                        class="w-full bg-parchment border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather">
                                </div>
                            </div>
                            <div>
                                <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Alamat Lengkap</span>
                                <textarea name="address" rows="3"
                                    class="w-full bg-parchment border border-espresso/20 text-espresso px-4 py-3 font-sans text-sm focus:outline-none focus:border-leather resize-none"></textarea>
                            </div>
                            <button type="submit"
                                class="bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-3 px-6 w-fit transition duration-300">
                                Simpan Alamat
                            </button>
                        </form>
                    </div>

                    <!-- Daftar Alamat -->
                    @forelse($addresses as $address)
                        <div class="border border-espresso/10 bg-parchment-dim p-6 mb-4">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <span class="font-sans text-sm font-medium text-espresso">{{ $address->recipient_name }}</span>
                                    @if($address->label)
                                        <span class="font-mono text-[10px] text-leather uppercase tracking-widest ml-2 border border-leather px-2 py-0.5">{{ $address->label }}</span>
                                    @endif
                                    @if($address->is_default)
                                        <span class="font-mono text-[10px] text-parchment bg-leather uppercase tracking-widest ml-2 px-2 py-0.5">Utama</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-stone-soft text-sm mb-1">{{ $address->phone }}</p>
                            <p class="text-stone-soft text-sm mb-4">{{ $address->address }}, {{ $address->city }} {{ $address->postal_code }}</p>

                            <div class="flex gap-4 font-mono text-[11px] uppercase tracking-widest">
                                @unless($address->is_default)
                                    <form action="{{ route('profile.addresses.default', $address) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-leather hover:underline">Jadikan Utama</button>
                                    </form>
                                @endunless
                                <form action="{{ route('profile.addresses.destroy', $address) }}" method="POST"
                                      onsubmit="return confirm('Hapus alamat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-800 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-stone-soft text-sm py-6">Belum ada alamat tersimpan.</div>
                    @endforelse
                </div>

            </div>
        </div>
    </main>

</body>
</html>