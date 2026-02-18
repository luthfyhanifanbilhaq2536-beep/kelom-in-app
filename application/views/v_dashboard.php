<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelom Geulis - Pemasaran Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap');
        
        .adidas-font { font-family: 'Archivo Black', sans-serif; text-transform: uppercase; }
        
        /* Smooth transition untuk semua elemen hover */
        * { transition: all 0.3s ease-in-out; }

        /* Animasi muncul saat scroll */
        .reveal { opacity: 0; transform: translateY(30px); }
        .reveal.active { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="bg-gray-50">

    <nav class="bg-white shadow-md p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold text-pink-600">KelomGeulis.id</h1>
            <div class="space-x-6">
                <a href="#home" class="text-gray-600 hover:text-pink-600">Home</a>
                <a href="#katalog" class="text-gray-600 hover:text-pink-600">Katalog</a>
                <a href="#" class="bg-pink-600 text-white px-4 py-2 rounded-lg hover:bg-pink-700">Login</a>
            </div>
        </div>
    </nav>

    <header id="home" class="container mx-auto mt-10 p-6 bg-white rounded-2xl shadow-sm flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
            <h2 class="text-4xl font-extrabold text-gray-800 leading-tight">
                Lestarikan Budaya <br> <span class="text-pink-600">Langkah yang Cantik</span>
            </h2>
            <p class="mt-4 text-gray-600">Aplikasi Pemasaran Digital Kelom Geulis Tasikmalaya. Produk lokal kualitas global.</p>
            <button class="mt-6 bg-pink-600 text-white px-8 py-3 rounded-full font-semibold shadow-lg hover:scale-105 transition">Cek Katalog</button>
        </div>
        <div class="md:w-1/2 mt-8 md:mt-0">
            <img src="https://via.placeholder.com/500x300" alt="Kelom Geulis" class="rounded-xl shadow-md">
        </div>
    </header>
    <section id="katalog" class="max-w-[1440px] mx-auto px-4 md:px-10 py-12">
        <h2 class="adidas-font text-3xl mb-8 tracking-tighter">Koleksi Terbaru</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
    <?php foreach($produk as $p): ?>
    <div class="group relative flex flex-col h-full bg-white border border-transparent hover:border-gray-200 p-2 transition-all">
        <div class="relative aspect-[3/4] overflow-hidden bg-gray-100">
            <div class="absolute top-0 left-0 z-10">
                <span class="bg-black text-white text-[10px] font-bold px-2 py-1 uppercase tracking-tighter">New Arrival</span>
            </div>

            <img src="<?= base_url('assets/img/' . ($p->foto_produk ? $p->foto_produk : 'default-kelom.jpg')); ?>" 
                 alt="<?= $p->nama_produk; ?>" 
                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
            
            <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                <button class="w-full bg-white text-black py-2 text-xs font-bold uppercase tracking-widest shadow-xl hover:bg-black hover:text-white">
                    + Keranjang
                </button>
            </div>
        </div>

        <div class="mt-4 flex flex-col flex-grow">
            <div class="flex justify-between items-start">
                <h3 class="text-sm font-bold uppercase tracking-tight text-gray-900 leading-tight truncate pr-2">
                    <?= $p->nama_produk; ?>
                </h3>
                <button class="text-gray-400 hover:text-red-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                </button>
            </div>
            
            <p class="text-[10px] text-gray-500 uppercase tracking-widest mt-1">Kategori: Kelom Tradisional</p>
            
            <div class="mt-auto pt-3">
                <span class="text-sm font-bold bg-gray-100 px-2 py-1">
                    Rp <?= number_format($p->harga_dasar, 0, ',', '.'); ?>
                </span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
    </section>
    <section class="container mx-auto mt-10 grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
        <div class="bg-pink-100 p-6 rounded-xl border-l-4 border-pink-500">
            <h3 class="font-bold text-pink-800">Custom Design</h3>
            <p class="text-sm text-pink-700">Bisa pesan motif ukiran sesuai selera kamu.</p>
        </div>
        <div class="bg-blue-100 p-6 rounded-xl border-l-4 border-blue-500">
            <h3 class="font-bold text-blue-800">Asli Tasikmalaya</h3>
            <p class="text-sm text-blue-700">Langsung dari pengrajin lokal terbaik.</p>
        </div>
        <div class="bg-green-100 p-6 rounded-xl border-l-4 border-green-500">
            <h3 class="font-bold text-green-800">Kualitas Ekspor</h3>
            <p class="text-sm text-green-700">Kayu pilihan dan ukiran tangan halus.</p>
        </div>
    </section>
    <footer class="bg-black text-white mt-20">
        <div class="max-w-[1440px] mx-auto px-4 md:px-10 py-16 grid grid-cols-2 md:grid-cols-4 gap-10">
            <div class="col-span-2 md:col-span-1">
                <h1 class="text-2xl font-bold tracking-tighter mb-4">KelomGeulis.id</h1>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Membawa warisan budaya Tasikmalaya ke dunia digital. Setiap pasang kelom adalah karya seni yang dipahat dengan cinta.
                </p>
            </div>

            <div>
                <h4 class="font-bold uppercase tracking-widest text-sm mb-6">Produk</h4>
                <ul class="text-gray-400 text-sm space-y-4 uppercase font-semibold">
                    <li><a href="#" class="hover:text-white transition">Kelom Ukir</a></li>
                    <li><a href="#" class="hover:text-white transition">Kelom Batik</a></li>
                    <li><a href="#" class="hover:text-white transition">Custom Design</a></li>
                    <li><a href="#" class="hover:text-white transition text-red-500">Sale</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold uppercase tracking-widest text-sm mb-6">Bantuan</h4>
                <ul class="text-gray-400 text-sm space-y-4">
                    <li><a href="#" class="hover:text-white transition">Status Pesanan</a></li>
                    <li><a href="#" class="hover:text-white transition">Cara Ukur Kaki</a></li>
                    <li><a href="#" class="hover:text-white transition">Pengiriman</a></li>
                    <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold uppercase tracking-widest text-sm mb-6">Ikuti Kami</h4>
                <div class="flex space-x-4">
                    <a href="#" class="bg-white p-2 rounded-full text-black hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="bg-white p-2 rounded-full text-black hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-800">
            <div class="max-w-[1440px] mx-auto px-4 md:px-10 py-6 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
                <p>&copy; 2026 KelomGeulis.id - EBX Project by Luthfy. All Rights Reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-white transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>
    <script>
        // 1. Sticky Navbar Effect saat di-scroll
        const nav = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('shadow-xl', 'py-2');
                nav.classList.remove('shadow-md', 'p-4');
            } else {
                nav.classList.add('shadow-md', 'p-4');
                nav.classList.remove('shadow-xl', 'py-2');
            }
        });

        // 2. Reveal Animation (Muncul saat di-scroll)
        const reveals = document.querySelectorAll("section, header");
        const revealOnScroll = () => {
            reveals.forEach(reveal => {
                const windowHeight = window.innerHeight;
                const elementTop = reveal.getBoundingClientRect().top;
                const elementVisible = 150;
                if (elementTop < windowHeight - elementVisible) {
                    reveal.classList.add("active");
                    reveal.style.opacity = "1";
                    reveal.style.transform = "translateY(0)";
                }
            });
        }
        
        // Inisialisasi reveal
        reveals.forEach(el => {
            el.style.opacity = "0";
            el.style.transform = "translateY(30px)";
            el.style.transition = "all 0.8s ease-out";
        });
        
        window.addEventListener("scroll", revealOnScroll);
        revealOnScroll(); // Jalankan sekali saat load

        // 3. Efek klik pada kartu produk
        const cards = document.querySelectorAll('.group.cursor-pointer');
        cards.forEach(card => {
            card.addEventListener('click', function() {
                const productName = this.querySelector('h3').innerText;
                alert('Membuka detail produk: ' + productName);
                // Nanti di sini bisa kamu ganti dengan: window.location.href = 'detail/' + id;
            });
        });
    </script>
</body>
</html>