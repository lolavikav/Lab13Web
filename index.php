<?php
include "koneksi.php";

// pagination
$per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $per_page;

// keyword pencarian
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";

// query data + search
if ($keyword != "") {
    $query = "
        SELECT * FROM barang
        WHERE nama_barang LIKE '%$keyword%'
        OR kategori LIKE '%$keyword%'
        LIMIT $start, $per_page
    ";

    $count = "
        SELECT COUNT(*) FROM barang
        WHERE nama_barang LIKE '%$keyword%'
        OR kategori LIKE '%$keyword%'
    ";
} else {
    $query = "SELECT * FROM barang LIMIT $start, $per_page";
    $count = "SELECT COUNT(*) FROM barang";
}

$data = mysqli_query($conn, $query);
$total_data = mysqli_fetch_row(mysqli_query($conn, $count))[0];
$total_page = ceil($total_data / $per_page);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang Elektronik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Data Barang Elektronik</h2>

    <!-- FORM SEARCH -->
    <form method="GET" class="form-search">
        <input type="text" name="keyword"
               placeholder="Cari nama / kategori barang..."
               value="<?= htmlspecialchars($keyword); ?>">
        <button type="submit">Cari</button>
        <a href="index.php" class="btn-reset">Reset</a>
    </form>

    <a href="tambah.php" class="btn-tambah">+ Tambah Barang</a>

    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        if (mysqli_num_rows($data) > 0) {
            while ($row = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td>
    <img src="images/<?= $row['gambar']; ?>" alt="<?= $row['nama_barang']; ?>" width="100">
            </td>
            <td><?= $row['nama_barang']; ?></td>
            <td><?= $row['kategori']; ?></td>
            <td><?= number_format($row['harga_jual']); ?></td>
            <td><?= number_format($row['harga_beli']); ?></td>
            <td><?= $row['stok']; ?></td>
            <td class="aksi">
                <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                <a href="hapus.php?id=<?= $row['id']; ?>"
                   class="btn-hapus"
                   onclick="return confirm('Yakin hapus data?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='7'>Data tidak ditemukan</td></tr>";
        }
        ?>
    </table>

    <!-- PAGINATION -->
    <div class="pagination">
        <?php if ($page > 1) { ?>
            <a href="?page=<?= $page - 1 ?>&keyword=<?= $keyword ?>">Previous</a>
        <?php } ?>

        <?php for ($i = 1; $i <= $total_page; $i++) { ?>
            <a href="?page=<?= $i ?>&keyword=<?= $keyword ?>"
               class="<?= ($i == $page) ? 'active' : '' ?>">
               <?= $i ?>
            </a>
        <?php } ?>

        <?php if ($page < $total_page) { ?>
            <a href="?page=<?= $page + 1 ?>&keyword=<?= $keyword ?>">Next</a>
        <?php } ?>
    </div>

</div>

</body>
</html>
