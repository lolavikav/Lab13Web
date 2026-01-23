# Membuat Pencarian Data

## Nama: Lola Seftyliani
## Kelas: Ti.24.A.4
## Nim: 312410339

# Membuat File `koneksi.php`
```html
<?php
$conn = mysqli_connect("localhost","root","","db_barang");
if(!$conn){
    die("Koneksi database gagal");
}
?>
```

File `koneksi.php` berfungsi untuk menghubungkan PHP dengan database MySQL. Koneksi dilakukan menggunakan fungsi `mysql_connect()` dengan parameter host, username, password, dana nama database. Jika koneksi gagal, sistem akan menampilkan pesan error untuk membantu proses debugging.

# Membuat File `Index.php`
```html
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
```

File `index.php` berfungsi sebagai halaman utama untuk menampilkan data barang. Halaman ini di lengkapi dengan fitur pencarian data menggunakan klausa `WHERE` dan `LIKE`, serta menampilkan gambar, harga jual, harga beli, dan stok barang. `Nilai <?= $keyword ?>` menjaga agar teks pencarian tidak hilang setelah submit.

# HASIL DARI BROWSER
<img width="1917" height="945" alt="Screenshot 2026-01-23 165352" src="https://github.com/user-attachments/assets/848fc903-1411-4d5d-b72c-1cad63d02033" />
<img width="1904" height="934" alt="Screenshot 2026-01-23 165539" src="https://github.com/user-attachments/assets/c9259e7f-ee69-4fd1-b8e7-bb06a5c767a1" />

