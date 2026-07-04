<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | HeritageWorks</title>
    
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
    </style>
</head>
<body class="bg-parchment text-espresso font-sans antialiased min-h-screen">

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

    <div class="max-w-site mx-auto px-edge pt-8 font-mono text-xs tracking-[0.05em] uppercase text-espresso/60">
        <a href="/" class="hover:text-leather transition">Home</a> / 
        <a href="/" class="hover:text-leather transition">Collection</a> / 
        <span class="text-espresso">{{ $product->name }}</span>
    </div>

    @php
        $avgRating = $product->reviews->avg('rating') ?? 0;
        $reviewCount = $product->reviews->count();
    @endphp

    <main class="max-w-site mx-auto px-edge py-12" x-data="{ activeImage: '{{ asset('storage/' . $product->image) }}' }">
        <div class="flex flex-col md:flex-row gap-12">
            
            <!-- KIRI: Galeri Foto -->
            <div class="w-full md:w-1/2">
                <div class="bg-parchment-dim aspect-[3/4] mb-4 overflow-hidden border border-espresso/10 shadow-sm">
                    <img :src="activeImage" alt="{{ $product->name }}" class="w-full h-full object-cover transition duration-300">
                </div>
                
                <div class="flex gap-4 overflow-x-auto pb-2">
                    <div @click="activeImage = '{{ asset('storage/' . $product->image) }}'" 
                         class="w-20 h-24 shrink-0 bg-parchment-dim cursor-pointer border transition" 
                         :class="activeImage === '{{ asset('storage/' . $product->image) }}' ? 'border-leather opacity-100' : 'border-espresso/10 opacity-50 hover:opacity-100'">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                    </div>

                    @if($product->gallery)
                        @foreach($product->gallery as $galleryImage)
                        <div @click="activeImage = '{{ asset('storage/' . $galleryImage) }}'" 
                             class="w-20 h-24 shrink-0 bg-parchment-dim cursor-pointer border transition" 
                             :class="activeImage === '{{ asset('storage/' . $galleryImage) }}' ? 'border-leather opacity-100' : 'border-espresso/10 opacity-50 hover:opacity-100'">
                            <img src="{{ asset('storage/' . $galleryImage) }}" class="w-full h-full object-cover">
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- KANAN: Detail Informasi Produk -->
            <div class="w-full md:w-1/2 flex flex-col justify-start">
                <div class="flex items-start justify-between gap-4 mb-2">
                    <div class="text-leather font-mono text-xs tracking-[0.08em] uppercase">HeritageWorks Exclusive</div>

                    @auth
                        <form action="{{ route('wishlist.toggle', $product->slug) }}" method="POST">
                            @csrf
                            <button type="submit" class="flex items-center gap-2 text-xs font-mono uppercase tracking-widest {{ $isWishlisted ? 'text-leather' : 'text-stone-soft hover:text-espresso' }} transition">
                                <span class="text-base leading-none">{!! $isWishlisted ? '&#9829;' : '&#9825;' !!}</span>
                                {{ $isWishlisted ? 'Tersimpan' : 'Simpan' }}
                            </button>
                        </form>
                    @endauth
                </div>
                
                <h1 class="text-3xl md:text-4xl font-serif text-espresso mb-2 leading-tight">{{ $product->name }}</h1>

                <div class="flex items-center gap-2 mb-4">
                    <div class="flex text-leather text-sm">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($avgRating))
                                <span>&#9733;</span>
                            @else
                                <span class="text-espresso/20">&#9733;</span>
                            @endif
                        @endfor
                    </div>
                    <span class="text-stone-soft text-xs font-mono">
                        {{ number_format($avgRating, 1) }} ({{ $reviewCount }} ulasan)
                    </span>
                </div>

                <div class="text-2xl text-leather font-sans mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                <div class="border-t border-b border-espresso/10 py-6 mb-6">
                    <p class="text-stone-soft text-sm leading-relaxed whitespace-pre-line">
                        {{ $product->description ?? 'Deskripsi produk belum ditambahkan.' }}
                    </p>
                </div>

                <div x-data="{ selectedVariant: null, selectedStock: 0 }" class="flex flex-col gap-6">

                    <div class="flex flex-row gap-12 mb-2">
                        <div>
                            <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Ukuran</span>
                            <div class="flex gap-2 flex-wrap">
                                @forelse($product->variants as $variant)
                                    <button type="button"
                                        @click="selectedVariant = {{ $variant->id }}; selectedStock = {{ $variant->stock }}"
                                        :class="selectedVariant === {{ $variant->id }} ? 'border-leather bg-leather text-parchment' : 'border-espresso/20 bg-parchment-dim text-espresso hover:border-leather'"
                                        class="border px-4 py-2 font-mono font-semibold text-xs transition {{ $variant->stock <= 0 ? 'opacity-30 cursor-not-allowed' : '' }}"
                                        {{ $variant->stock <= 0 ? 'disabled' : '' }}>
                                        {{ $variant->size }}
                                    </button>
                                 @empty
                                    <span class="text-stone-soft text-sm">Belum ada varian ukuran.</span>
                                 @endforelse
                            </div>
                        </div>
                        <div>
                            <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Stok Tersedia</span>
                            <span class="text-base font-medium text-espresso" x-text="selectedVariant ? selectedStock + ' Pcs' : '-'"></span>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="bg-leather/10 border border-leather text-leather text-sm px-4 py-3 font-mono">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-900/10 border border-red-800 text-red-800 text-sm px-4 py-3 font-mono">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($product->variants->count() > 0)
                    <form action="{{ route('cart.add', $product->slug) }}" method="POST" class="flex flex-col gap-4">
                        @csrf
                        <input type="hidden" name="variant_id" :value="selectedVariant">

                    <div>
                        <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-2">Jumlah</span>
                        <input type="number" name="quantity" value="1" min="1" :max="selectedStock"
                            class="w-24 bg-parchment-dim border border-espresso/20 text-espresso px-4 py-2 font-mono text-sm focus:outline-none focus:border-leather">
                    </div>

                    <button type="submit" :disabled="!selectedVariant"
                            class="bg-leather hover:bg-leather/90 disabled:opacity-40 disabled:cursor-not-allowed text-parchment font-mono text-xs font-bold uppercase tracking-widest py-4 px-8 w-full transition duration-300">
                        Add to Cart
                    </button>
                    </form>
                    @else
                    <button disabled class="bg-espresso/20 text-espresso/40 font-mono text-xs font-bold uppercase tracking-widest py-4 px-8 w-full cursor-not-allowed">
                        Stok Habis
                    </button>
                    @endif
            </div>
            </div>
            
        </div>

        <!-- ================= RATING & REVIEW SECTION ================= -->
        <div class="mt-16 border-t border-espresso/10 pt-12">
            <h2 class="text-2xl font-serif text-espresso mb-8">Rating &amp; Ulasan</h2>

            <div class="flex flex-col md:flex-row gap-12">

                <!-- KIRI: Ringkasan Rating + Form Review -->
                <div class="w-full md:w-1/3 flex flex-col gap-8">
                    <div class="bg-parchment-dim border border-espresso/10 p-6 text-center">
                        <div class="text-4xl font-serif text-espresso mb-2">{{ number_format($avgRating, 1) }}</div>
                        <div class="flex justify-center text-leather text-lg mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($avgRating))
                                    <span>&#9733;</span>
                                @else
                                    <span class="text-espresso/20">&#9733;</span>
                                @endif
                            @endfor
                        </div>
                        <div class="text-stone-soft text-xs font-mono uppercase tracking-widest">
                            Berdasarkan {{ $reviewCount }} {{ $reviewCount == 1 ? 'ulasan' : 'ulasan' }}
                        </div>
                    </div>

                    @auth
                        @php
                            $alreadyReviewed = $product->reviews->where('user_id', auth()->id())->isNotEmpty();
                            $canReview = $product->hasBeenPurchasedBy(auth()->id());
                        @endphp

                        @if($alreadyReviewed)
                            <div class="bg-parchment-dim border border-espresso/10 p-6 text-center">
                                <p class="text-stone-soft text-sm">Anda sudah memberikan ulasan untuk produk ini. Terima kasih!</p>
                            </div>
                        @elseif(!$canReview)
                            <div class="bg-parchment-dim border border-espresso/10 p-6 text-center">
                                <p class="text-stone-soft text-sm">Anda bisa memberi ulasan setelah membeli produk ini.</p>
                            </div>
                        @else
                            <div>
                                <span class="block font-mono text-[11px] text-espresso/50 uppercase tracking-widest mb-3">Tulis Ulasan Anda</span>
                                <form action="{{ route('review.store', $product->slug) }}" method="POST" x-data="{ rating: 0, hover: 0 }" class="flex flex-col gap-4">
                                    @csrf
                                    <input type="hidden" name="rating" x-model="rating">

                                    <div class="flex gap-1 text-2xl">
                                        <template x-for="star in [1,2,3,4,5]" :key="star">
                                            <button type="button"
                                                    @click="rating = star"
                                                    @mouseenter="hover = star"
                                                    @mouseleave="hover = 0"
                                                    :class="(hover || rating) >= star ? 'text-leather' : 'text-espresso/20'"
                                                    class="transition">
                                                &#9733;
                                            </button>
                                        </template>
                                    </div>

                                    <textarea name="comment" rows="4"
                                        placeholder="Bagikan pengalaman Anda dengan produk ini..."
                                        class="w-full bg-parchment-dim border border-espresso/20 text-espresso text-sm px-4 py-3 font-sans focus:outline-none focus:border-leather resize-none"></textarea>

                                    <button type="submit" :disabled="rating === 0"
                                            class="bg-leather hover:bg-leather/90 disabled:opacity-40 disabled:cursor-not-allowed text-parchment font-mono text-xs font-bold uppercase tracking-widest py-3 px-6 w-full transition duration-300">
                                        Kirim Ulasan
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="bg-parchment-dim border border-espresso/10 p-6 text-center">
                            <p class="text-stone-soft text-sm mb-4">Masuk untuk memberikan ulasan pada produk ini.</p>
                            <a href="{{ route('login') }}"
                               class="inline-block bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-3 px-6 transition duration-300">
                                Masuk Sekarang
                            </a>
                        </div>
                    @endauth
                </div>

                <!-- KANAN: Daftar Review -->
                <div class="w-full md:w-2/3">
                    @forelse($product->reviews->sortByDesc('created_at') as $review)
                        <div class="border-b border-espresso/10 py-6 first:pt-0 last:border-b-0">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-sans text-sm font-medium text-espresso">
                                    {{ $review->user->name ?? 'Pengguna' }}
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
                            <p class="text-stone-soft text-sm leading-relaxed">
                                {{ $review->comment }}
                            </p>
                        </div>
                    @empty
                        <div class="text-stone-soft text-sm py-6">
                            Belum ada ulasan untuk produk ini. Jadilah yang pertama memberikan ulasan!
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
        <!-- ============= END RATING & REVIEW SECTION ============= -->

        <!-- ================= PRODUK TERKAIT SECTION ================= -->
        @if($relatedProducts->count() > 0)
        <div class="mt-16 border-t border-espresso/10 pt-12">
            <h2 class="text-2xl font-serif text-espresso mb-8">Kamu Mungkin Juga Suka</h2>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-y-8 gap-x-6">
                @foreach($relatedProducts as $related)
                <a href="{{ route('product.detail', $related->slug) }}" class="group cursor-pointer block">
                    <div class="bg-parchment-dim aspect-[3/4] relative overflow-hidden mb-4 border border-espresso/10">
                        @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-espresso-soft text-[11px] font-mono">No Image</div>
                        @endif

                        @if($related->category)
                            <div class="absolute top-4 left-4 bg-parchment text-espresso text-[11px] font-mono tracking-[0.08em] uppercase px-3 py-1 border border-espresso/20">
                                {{ $related->category->name }}
                            </div>
                        @endif
                    </div>

                    <h3 class="text-base font-serif mb-1 text-espresso group-hover:text-leather transition duration-500">{{ $related->name }}</h3>
                    <p class="text-[13px] font-sans text-stone-soft">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                </a>
                @endforeach
            </div>
        </div>
        @endif
        <!-- ============= END PRODUK TERKAIT SECTION ============= -->

    </main>

</body>
</html>