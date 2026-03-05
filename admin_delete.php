<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: admin_products.php'); exit; }

$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($res);
if (!$row) { echo 'Produk tidak ditemukan'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // delete image file
    if (!empty($row['image_url']) && file_exists(__DIR__.'/img/'.$row['image_url'])) {
        @unlink(__DIR__.'/img/'.$row['image_url']);
    }
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    header('Location: admin_products.php'); exit;
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hapus Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-gray-100">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-xl font-bold mb-4">Hapus Produk #<?php echo $row['id']; ?></h1>
        <p>Apakah Anda yakin ingin menghapus produk <strong><?php echo htmlspecialchars($row['name']); ?></strong> ?</p>
        <form method="post" class="mt-4">
            <a href="admin_products.php" class="mr-4 text-gray-600">Batal</a>
            <button class="bg-red-600 text-white px-4 py-2 rounded">Ya, hapus</button>
        </form>
    </div>
</body>
</html>
