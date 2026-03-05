<?php
include 'koneksi.php';
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin - Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-gray-100">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Manajemen Produk</h1>
            <div class="space-x-2">
                <a href="admin.php" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</a>
                <a href="index.php" class="text-sm text-gray-600">Lihat toko</a>
            </div>
        </div>

        <table class="w-full table-auto border-collapse">
            <thead>
                <tr class="text-left text-sm text-gray-600 border-b">
                    <th class="py-2">ID</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT id, name, price, stock, image_url FROM products ORDER BY id DESC");
            while ($r = mysqli_fetch_assoc($res)) :
            ?>
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 w-12"><?php echo $r['id']; ?></td>
                    <td class="py-3 w-28">
                        <?php if (!empty($r['image_url']) && file_exists(__DIR__.'/img/'.$r['image_url'])): ?>
                            <img src="img/<?php echo htmlspecialchars($r['image_url']); ?>" class="w-20 h-12 object-cover rounded" alt="">
                        <?php else: ?>
                            <div class="w-20 h-12 bg-gray-200 rounded"></div>
                        <?php endif; ?>
                    </td>
                    <td class="py-3"><?php echo htmlspecialchars($r['name']); ?></td>
                    <td class="py-3">Rp <?php echo number_format($r['price'],0,',','.'); ?></td>
                    <td class="py-3"><?php echo $r['stock']; ?></td>
                    <td class="py-3 text-right">
                        <a href="admin_edit.php?id=<?php echo $r['id']; ?>" class="text-blue-600 mr-3">Edit</a>
                        <a href="admin_delete.php?id=<?php echo $r['id']; ?>" class="text-red-600">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
