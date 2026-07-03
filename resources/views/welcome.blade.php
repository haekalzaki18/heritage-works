<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HeritageWorks | Collection</title>
    
    <!-- Memanggil Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Mengunci Konfigurasi Persis Seperti variables.css Anda -->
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
                    maxWidth: {
                        'site': '1400px',
                    },
                    spacing: {
                        'edge': '6vw',
                    }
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
        
        .filter-checkbox { width: 14px; height: 14px; accent-color: #B8975A; }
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
                <a href="/" class="nav-link active text-espresso font-medium">Collection</a>
                <a href="{{ route('lookbook') }}" class="nav-link text-stone-soft hover:text-espresso transition">Lookbook</a>
                <a href="{{ route('archive') }}" class="nav-link text-stone-soft hover:text-espresso transition">Archive</a>
                <a href="{{ route('about') }}" class="nav-link text-stone-soft hover:text-espresso transition">About</a>
            </nav>

            <div class="flex items-center gap-6 text-[13px]">
                @auth
                    <a href="{{ route('wishlist.index') }}" class="text-stone-soft hover:text-espresso transition">Wishlist</a>
                @endauth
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

    <!-- Page Header / Hero Banner -->
    <div class="relative w-full min-h-[50vh] flex items-end px-edge pb-12 bg-cover bg-center overflow-hidden" style="background-image: url('{{ asset('images/page-header-bg.jpg') }}');">
        <div class="absolute inset-0 bg-gradient-to-b from-[#1F2A44]/35 to-[#1F2A44]/85 z-0"></div>
        
        <div class="relative z-10 w-full max-w-site mx-auto">
            <div class="font-mono text-xs tracking-[0.05em] uppercase text-espresso/70 mb-4">
                <a href="/" class="hover:text-leather transition">Home</a> / Collection
            </div>
            <h1 class="text-4xl md:text-[56px] font-serif text-espresso leading-none">All Collections</h1>
        </div>
    </div>

    <!-- Collection Layout -->
    <div class="max-w-site mx-auto grid grid-cols-1 md:grid-cols-[220px_1fr] gap-12 px-edge py-12">
        
        <!-- Sidebar Filters -->
        <aside class="border-b border-espresso/20 pb-8 md:border-none md:pb-0">
            <form id="filter-form" method="GET" action="{{ url('/') }}">

                <!-- Search Box -->
                <h4 class="font-mono text-[11px] tracking-[0.08em] uppercase text-leather mb-4">Search</h4>
                <div class="border-b border-espresso/20 pb-6 mb-8">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari produk..."
                           class="w-full bg-parchment-dim border border-espresso/20 text-espresso text-[13px] px-3 py-2 font-sans focus:outline-none focus:border-leather">
                </div>

                <h4 class="font-mono text-[11px] tracking-[0.08em] uppercase text-leather mb-4">Category</h4>
                <div class="border-b border-espresso/20 pb-6 mb-8">
                    @forelse($categories as $category)
                        <label class="flex items-center gap-2 text-[13px] py-1.5 cursor-pointer group">
                            <input type="checkbox"
                                   name="category[]"
                                   value="{{ $category->id }}"
                                   class="filter-checkbox"
                                   onchange="document.getElementById('filter-form').submit()"
                                   {{ in_array($category->id, request('category', [])) ? 'checked' : '' }}>
                            <span class="{{ in_array($category->id, request('category', [])) ? 'text-espresso' : 'text-stone-soft' }} group-hover:text-espresso transition">
                                {{ $category->name }} <span class="text-stone-soft/60">({{ $category->products_count }})</span>
                            </span>
                        </label>
                    @empty
                        <p class="text-stone-soft text-[13px]">Belum ada kategori.</p>
                    @endforelse
                </div>

                @if(request('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                @if(request()->has('category') || request()->filled('q'))
                    <a href="{{ url('/') }}" class="text-[12px] font-mono uppercase tracking-widest text-leather hover:underline">
                        Reset Filter
                    </a>
                @endif
            </form>
        </aside>

        <!-- Product Grid Area -->
        <main>
            <!-- Toolbar -->
            <div class="flex justify-between items-center mb-6 font-mono text-[11px] tracking-[0.05em] uppercase text-espresso/60">
                <span>
                    {{ $products->count() }} Produk
                    @if(request('q'))
                        &middot; Hasil untuk "{{ request('q') }}"
                    @endif
                </span>
                
                <select id="sort-select"
                        onchange="window.location.href = updateSortUrl(this.value)"
                        class="bg-transparent border border-espresso/20 px-2.5 py-1.5 font-mono text-[11px] text-espresso focus:outline-none focus:border-leather">
                    <option class="bg-parchment" value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                    <option class="bg-parchment" value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option class="bg-parchment" value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-y-8 gap-x-6">
                @if($products->count() > 0)
                    @foreach($products as $product)
                    <div class="group relative">
                        <a href="{{ route('product.detail', $product->slug) }}" class="cursor-pointer block">
                            <div class="bg-parchment-dim aspect-[3/4] relative overflow-hidden mb-4 border border-espresso/10">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-espresso-soft text-[11px] font-mono">No Image</div>
                                @endif

                                @if($product->category)
                                    <div class="absolute top-4 left-4 bg-parchment text-espresso text-[11px] font-mono tracking-[0.08em] uppercase px-3 py-1 border border-espresso/20">
                                        {{ $product->category->name }}
                                    </div>
                                @endif
                            </div>
                            
                            <h3 class="text-base font-serif mb-1 text-espresso group-hover:text-leather transition duration-500">{{ $product->name }}</h3>
                            <p class="text-[13px] font-sans text-stone-soft">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </a>

                        @auth
                            <form action="{{ route('wishlist.toggle', $product->slug) }}" method="POST" class="absolute top-4 right-4 z-20">
                                @csrf
                                <button type="submit" class="w-8 h-8 flex items-center justify-center bg-parchment/90 border border-espresso/20 rounded-full hover:border-leather transition">
                                    @if(in_array($product->id, $wishlistedIds))
                                        <span class="text-leather text-base leading-none">&#9829;</span>
                                    @else
                                        <span class="text-espresso/40 text-base leading-none">&#9825;</span>
                                    @endif
                                </button>
                            </form>
                        @endauth
                    </div>
                    @endforeach
                @else
                    <div class="col-span-full py-16 text-center text-stone-soft font-mono text-sm border border-espresso/20">
                        Tidak ada produk yang cocok dengan filter ini.
                    </div>
                @endif
            </div>
            
            @if($products->count() > 0)
            <div class="flex justify-center gap-4 mt-16 font-mono text-sm text-espresso">
                <span class="w-8 h-8 flex items-center justify-center bg-leather text-parchment border border-leather cursor-pointer">1</span>
                <span class="w-8 h-8 flex items-center justify-center border border-espresso/20 hover:border-leather transition cursor-pointer">2</span>
            </div>
            @endif

        </main>
    </div>

    <script>
        function updateSortUrl(sortValue) {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', sortValue);
            return url.toString();
        }
    </script>

</body>
</html>