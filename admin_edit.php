<?php
include 'koneksi.php';
ini_set('display_errors',1); error_reporting(E_ALL);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: admin_products.php'); exit; }

// fetch
$res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$row = mysqli_fetch_assoc($res);
if (!$row) { echo 'Produk tidak ditemukan'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $slug = strtolower(str_replace(' ', '-', $name));

    // handle image
    $saveName = $row['image_url'];
    if (!empty($_FILES['image']['name'])) {
        if (!is_dir(__DIR__.'/img')) mkdir(__DIR__.'/img',0755,true);
        $filename = basename($_FILES['image']['name']);
        $safe = time().'_'.preg_replace('/[^A-Za-z0-9._-]/','_',$filename);
        $dest = __DIR__.'/img/'.$safe;
        if (move_uploaded_file($_FILES['image']['tmp_name'],$dest)) {
            // remove old
            if (!empty($row['image_url']) && file_exists(__DIR__.'/img/'.$row['image_url'])) @unlink(__DIR__.'/img/'.$row['image_url']);
            $saveName = $safe;
        }
    }

    $sql = "UPDATE products SET category_id=?, name=?, slug=?, description=?, price=?, stock=?, image_url=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'isssdisi', $category_id, $name, $slug, $description, $price, $stock, $saveName, $id);
    if (mysqli_stmt_execute($stmt)) {
        header('Location: admin_products.php'); exit;
    } else {
        echo 'Update gagal: '.mysqli_stmt_error($stmt);
    }
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-8 bg-gray-100">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-xl font-bold mb-4">Edit Produk #<?php echo $row['id']; ?></h1>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm">Nama</label>
                <input name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required class="w-full p-2 border rounded">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <input type="number" name="price" value="<?php echo $row['price']; ?>" class="p-2 border rounded">
                <input type="number" name="stock" value="<?php echo $row['stock']; ?>" class="p-2 border rounded">
            </div>
            <div>
                <label class="block text-sm">Deskripsi</label>
                <textarea name="description" class="w-full p-2 border rounded"><?php echo htmlspecialchars($row['description']); ?></textarea>
            </div>
            <div>
                <label class="block text-sm">Gambar (kosongkan jika tidak mengganti)</label>
                <input type="file" name="image" class="w-full p-2 border rounded">
                <?php if (!empty($row['image_url']) && file_exists(__DIR__.'/img/'.$row['image_url'])): ?>
                    <img src="img/<?php echo htmlspecialchars($row['image_url']); ?>" class="w-32 mt-2">
                <?php endif; ?>
            </div>
            <div class="flex justify-between">
                <a href="admin_products.php" class="text-gray-600">Batal</a>
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
