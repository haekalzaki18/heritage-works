<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil | HeritageWorks</title>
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
                        mono: ['"Space Mono"', 'monospace'],
                    },
                    maxWidth: { 'site': '1400px' },
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Space+Mono:ital,wght@0,400;0,700&display=swap');
    </style>
</head>
<body class="bg-parchment text-espresso font-sans antialiased min-h-screen flex items-center justify-center">

    <div class="max-w-lg mx-auto text-center px-6">
        <div class="text-leather font-mono text-xs uppercase tracking-widest mb-4">Pesanan Diterima</div>
        <h1 class="text-3xl font-serif mb-6">Terima Kasih, {{ $order->customer_name }}!</h1>
        <p class="text-stone-soft text-sm mb-8">
            Pesanan Anda dengan nomor <span class="text-leather font-mono">#{{ $order->id }}</span>
            telah kami terima dan sedang diproses. Konfirmasi akan dikirim ke {{ $order->customer_email }}.
        </p>

        <div class="border border-espresso/10 bg-parchment-dim p-6 text-left mb-8">
            <div class="flex justify-between text-sm mb-2">
                <span class="text-stone-soft">Total Pembayaran</span>
                <span class="text-leather font-mono">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-stone-soft">Status</span>
                <span class="font-mono uppercase text-xs">{{ $order->status }}</span>
            </div>
        </div>

        <a href="/" class="inline-block bg-leather hover:bg-leather/90 text-parchment font-mono text-xs font-bold uppercase tracking-widest py-4 px-8 transition">
            Kembali Belanja
        </a>
    </div>
</body>
</html>