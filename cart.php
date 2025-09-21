<?php
session_start();
include 'koneksi.php';

// Tambah produk ke keranjang
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // ambil data produk dari DB
    $result = $conn->query("SELECT * FROM produk WHERE id=$id");
    $produk = $result->fetch_assoc();

    if ($produk) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // kalau sudah ada di cart, tambahkan qty
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                'nama'   => $produk['nama'],
                'harga'  => $produk['harga'],
                'gambar' => $produk['gambar'],
                'qty'    => 1
            ];
        }
    }
    header("Location: cart.php");
    exit;
}

// Hapus produk dari keranjang
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit;
}

// Kosongkan keranjang
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Keranjang Belanja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h1 class="mb-4">Keranjang Belanja</h1>

  <a href="index.php" class="btn btn-secondary mb-3">← Lanjut Belanja</a>
  <a href="cart.php?action=clear" class="btn btn-danger mb-3"
     onclick="return confirm('Kosongkan keranjang?')">Kosongkan Keranjang</a>

  <?php if (!empty($_SESSION['cart'])) { ?>
    <table class="table table-bordered bg-white shadow-sm">
      <thead class="table-dark">
        <tr>
          <th>Produk</th>
          <th>Harga</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $grandTotal = 0;
        foreach ($_SESSION['cart'] as $id => $item) {
            $total = $item['harga'] * $item['qty'];
            $grandTotal += $total;
        ?>
        <tr>
          <td>
            <img src="<?php echo $item['gambar']; ?>" alt="" style="width:60px;height:60px;object-fit:cover;" class="me-2">
            <?php echo $item['nama']; ?>
          </td>
          <td>Rp <?php echo number_format($item['harga'],0,',','.'); ?></td>
          <td><?php echo $item['qty']; ?></td>
          <td>Rp <?php echo number_format($total,0,',','.'); ?></td>
          <td>
            <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="btn btn-sm btn-danger">Hapus</a>
          </td>
        </tr>
        <?php } ?>
        <tr>
          <td colspan="3" class="text-end fw-bold">Grand Total</td>
          <td colspan="2" class="fw-bold">Rp <?php echo number_format($grandTotal,0,',','.'); ?></td>
        </tr>
      </tbody>
    </table>
    <a href="#" class="btn btn-primary">Checkout</a>
  <?php } else { ?>
    <div class="alert alert-info">Keranjang masih kosong.</div>
  <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>