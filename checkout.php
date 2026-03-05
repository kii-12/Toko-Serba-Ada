<?php 
include 'koneksi.php';
$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $id"));

if (isset($_POST['bayar'])) {
    // Simulasi: Masukkan ke tabel orders dengan status 'paid'
    $name = $_POST['nama'];
    $total = $product['price'];
    mysqli_query($conn, "INSERT INTO orders (customer_name, customer_email, total_price, status) VALUES ('$name', 'user@email.com', '$total', 'paid')");
    echo "<script>alert('Pembayaran Berhasil (Formalitas)!'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold mb-4">Checkout</h2>
        <p class="mb-2">Anda akan membeli: <strong><?= $product['name']; ?></strong></p>
        <p class="text-blue-600 font-bold text-xl mb-6">Total: Rp <?= number_format($product['price'], 0, ',', '.'); ?></p>
        
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap Anda" class="w-full p-3 border rounded-lg mb-4" required>
            <button name="bayar" class="w-full bg-green-500 text-white font-bold py-3 rounded-lg hover:bg-green-600">
                Bayar Sekarang (Formalitas)
            </button>
        </form>
        <a href="index.php" class="block text-center mt-4 text-gray-500 text-sm">Batal</a>
    </div>
</body>
</html>