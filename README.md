# Membuat Pencarian Data

## Nama: Lola Seftyliani
## Kelas: Ti.24.A.4
## Nim: 312410339

## Membuat File `koneksi.php`
```html
<?php
$conn = mysqli_connect("localhost","root","","db_barang");
if(!$conn){
    die("Koneksi database gagal");
}
?>
```
