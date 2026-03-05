<?php include 'koneksi.php'; ?>
<?php
function getImagePath($name) {
    $name_clean = preg_replace('/[^A-Za-z0-9 _-]/', '', $name);
    $try_names = [
        $name_clean,
        strtolower(str_replace(' ', '_', $name_clean)),
        strtolower(str_replace(' ', '-', $name_clean)),
        strtolower(str_replace(' ', '', $name_clean))
    ];
    $exts = ['.png', '.jpg', '.jpeg', '.gif', '.webp'];
    foreach ($try_names as $tn) {
        foreach ($exts as $ext) {
            $p = $tn . $ext;
            if (file_exists(__DIR__ . '/' . $p)) return $p;
            if (file_exists(__DIR__ . '/img/' . $p)) return 'img/' . $p;
            if (file_exists(__DIR__ . '/images/' . $p)) return 'images/' . $p;
        }
    }
    return 'https://via.placeholder.com/400x300';
}
// kategori map (jika tidak punya table categories)
$category_map = [1 => 'Elektronik', 2 => 'Fashion', 3 => 'Aksesoris'];

function remoteUrlExists($url) {
    if (!preg_match('#^https?://#i', $url)) return false;
    // prefer curl
    if (function_exists('curl_version')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($code >= 200 && $code < 400);
    }
    // fallback to get_headers
    $h = @get_headers($url);
    if ($h && isset($h[0])) {
        return (strpos($h[0], '200') !== false || strpos($h[0], '302') !== false || strpos($h[0], '301') !== false);
    }
    return false;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-SHOP | Toko Pilihan Keluarga</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            /* Palette: Emerald Fresh */
            --primary: #10b981; /* Emerald 500 */
            --primary-dark: #059669; /* Emerald 600 */
            --accent: #f59e0b; /* Amber 500 - untuk tombol/perhatian */
            --dark: #1e293b; /* Slate 800 - untuk teks utama */
            --bg-light: #f8fafc; /* Slate 50 */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--dark);
        }

        /* Custom Colors for Tailwind */
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }
        .bg-accent { background-color: var(--accent) !important; }
        .border-primary { border-color: var(--primary) !important; }

        /* Elegant Hero */
        .hero-gradient {
            background: linear-gradient(135deg, #10b981 0%, #064e3b 100%);
            position: relative;
            overflow: hidden;
        }

        /* Glass effect for navbar */
        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .btn-main {
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.3);
        }

        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        }

        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="antialiased">

    <nav class="glass-nav shadow-sm p-4 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <a href="index.php" class="text-2xl font-bold tracking-tighter text-primary flex items-center">
                    <span class="bg-primary text-white p-1 rounded-md mr-2">E</span>SHOP
                </a>
                <div class="hidden md:flex items-center space-x-6 text-sm font-medium">
                    <a href="#" class="text-gray-600 hover:text-primary transition">Beranda</a>
                    <div class="relative group">
                        <button class="text-gray-600 group-hover:text-primary flex items-center">
                            Kategori <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div class="absolute hidden group-hover:block top-full left-0 w-48 bg-white shadow-xl rounded-xl border p-2 mt-2">
                             <a href="#" class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">Semua Produk</a>
                             <?php foreach ($category_map as $cid => $cname) : ?>
                                <a href="#" class="block px-4 py-2 hover:bg-emerald-50 rounded-lg"><?= htmlspecialchars($cname) ?></a>
                             <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div class="relative hidden sm:block">
                    <input id="searchInput" type="text" placeholder="Cari barang..." class="bg-gray-100 border-none rounded-full py-2 px-4 pl-10 focus:ring-2 focus:ring-primary w-48 lg:w-64 text-sm">
                    <svg class="w-4 h-4 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <a href="checkout.php" class="p-2 text-gray-600 hover:bg-gray-100 rounded-full relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="absolute top-0 right-0 bg-accent text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">0</span>
                </a>
                <a href="admin.php" class="hidden sm:block bg-primary text-white px-5 py-2 rounded-full text-sm font-semibold btn-main">Admin</a>
            </div>
        </div>
    </nav>

    <header class="container mx-auto mt-6 px-4">
        <div class="hero-gradient rounded-[2rem] p-8 md:p-16 text-white relative">
            <div class="relative z-10 max-w-2xl">
                <span class="bg-emerald-400/30 text-emerald-100 px-4 py-1 rounded-full text-xs font-bold tracking-widest uppercase">Koleksi 2026</span>
                <h1 class="text-4xl md:text-6xl font-bold mt-4 leading-tight">Gaya Hidup Berkualitas Dimulai di Sini.</h1>
                <p class="mt-6 text-emerald-50 opacity-90 text-lg">Dapatkan penawaran terbaik untuk produk pilihan dengan standar kualitas premium.</p>
                <div class="mt-8">
                    <a href="#products" class="bg-white text-emerald-700 px-8 py-4 rounded-2xl font-bold shadow-xl hover:bg-emerald-50 transition-all inline-block">Mulai Belanja</a>
                </div>
            </div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-emerald-400 opacity-20 rounded-full"></div>
        </div>
    </header>

    <section class="container mx-auto mt-12 px-4">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold">Jelajahi Produk</h2>
            <div class="flex gap-2">
                <button class="bg-white border p-2 rounded-lg hover:bg-gray-50 filter-btn" data-cat="all">Semua</button>
                <?php foreach ($category_map as $cid => $cname) : ?>
                    <button class="bg-white border p-2 rounded-lg hover:bg-gray-50 filter-btn" data-cat="<?= $cid ?>"><?= htmlspecialchars($cname) ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="products" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
             <?php
            $query = mysqli_query($conn, "SELECT * FROM products");
            while ($row = mysqli_fetch_assoc($query)) :
            ?>
            <?php
            if (!empty($row['image_url'])) {
                if (preg_match('#^https?://#i', $row['image_url'])) {
                    // check remote availability
                    if (remoteUrlExists($row['image_url'])) {
                        $imgPath = $row['image_url'];
                    } else {
                        // remote not reachable/404 -> fallback to local search
                        $imgPath = getImagePath($row['name']);
                    }
                } else {
                    $candidate = __DIR__ . '/img/' . $row['image_url'];
                    if (file_exists($candidate)) {
                        $imgPath = 'img/' . $row['image_url'];
                    } elseif (file_exists(__DIR__ . '/' . $row['image_url'])) {
                        $imgPath = $row['image_url'];
                    } else {
                        $imgPath = getImagePath($row['name']);
                    }
                }
            } else {
                $imgPath = getImagePath($row['name']);
            }
            ?>
            <div data-cat="<?= $row['category_id'] ?>" class="product-card bg-white rounded-3xl border border-gray-100 overflow-hidden flex flex-col">
                <div class="relative group overflow-hidden">
                    <img src="<?= $imgPath ?>" class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
                    <?php if($row['stock'] < 5): ?>
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur text-red-600 text-[10px] font-black px-2 py-1 rounded-lg uppercase shadow-sm">Hot Item</div>
                    <?php endif; ?>
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="font-bold text-gray-800 text-lg mb-2 line-clamp-1"><?= htmlspecialchars($row['name']) ?></h3>
                    <p class="text-gray-500 text-sm line-clamp-2 mb-4"><?= strip_tags($row['description']) ?></p>
                    <div class="mt-auto flex justify-between items-center">
                        <div>
                            <span class="block text-xs text-gray-400 uppercase font-bold tracking-wider">Harga</span>
                            <span class="text-xl font-bold text-primary">Rp <?= number_format($row['price'], 0, ',', '.') ?></span>
                        </div>
                        <a href="checkout.php?id=<?= $row['id'] ?>" class="bg-gray-900 text-white p-3 rounded-2xl hover:bg-primary transition-colors shadow-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-400 mt-24 py-16">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-left">
            <div>
                <h3 class="text-white font-bold text-2xl mb-6">E-SHOP</h3>
                <p class="text-sm leading-relaxed">Kami menghadirkan pengalaman belanja online yang elegan, aman, dan terpercaya dengan kurasi produk terbaik.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6 uppercase tracking-widest text-sm">Bantuan</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="#" class="hover:text-primary">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-primary">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-primary">Kontak Kami</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-6 uppercase tracking-widest text-sm">Newsletter</h4>
                <div class="flex">
                    <input type="text" placeholder="Email Anda" class="bg-slate-800 border-none rounded-l-xl px-4 py-3 w-full focus:ring-1 focus:ring-primary">
                    <button class="bg-primary text-white px-4 rounded-r-xl font-bold hover:bg-primary-dark">GABUNG</button>
                </div>
            </div>
        </div>
        <div class="container mx-auto px-4 mt-16 pt-8 border-t border-slate-800 text-center text-xs">
            © 2024 E-SHOP Elegant Store. All rights reserved.
        </div>
    </footer>

    <script>
        // Category filter + search
        (function(){
            const buttons = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('#products [data-cat]');
            const search = document.getElementById('searchInput');

            function setActive(btn){
                buttons.forEach(b=>{ b.classList.remove('bg-primary','text-white'); });
                if(btn) btn.classList.add('bg-primary','text-white');
            }

            function applyFilter(cat, q){
                q = (q||'').toLowerCase().trim();
                cards.forEach(card=>{
                    const cardCat = String(card.getAttribute('data-cat')||'all');
                    const title = (card.querySelector('h3')?.textContent||'').toLowerCase();
                    let show = (cat==='all' || cardCat===String(cat));
                    if(q) show = show && (title.indexOf(q)!==-1);
                    card.style.display = show ? '' : 'none';
                });
            }

            buttons.forEach(btn=>{
                btn.addEventListener('click', e=>{
                    const cat = btn.getAttribute('data-cat') || 'all';
                    setActive(btn);
                    applyFilter(cat, search?.value||'');
                });
            });

            if(search){
                search.addEventListener('input', ()=>{
                    const active = Array.from(buttons).find(b=>b.classList.contains('bg-primary')) || document.querySelector('.filter-btn[data-cat="all"]');
                    const cat = active?.getAttribute('data-cat') || 'all';
                    applyFilter(cat, search.value);
                });
            }
        })();
    </script>
</body>
</html>
