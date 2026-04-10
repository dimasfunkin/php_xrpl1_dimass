<?php 

$namaToko = "Open Commission Custom FNF Sprite";
$lokasiToko = "Ngawi Selatan Blok A-5 No.02";
$namaKasir = "Dimas Hotwil";
$tanggalTransaksi = "09 April 1975";
$nomorTransaksi = "98483972";

$namaProduk1 = "Beras 5kg";
$hargaProduk1 = 75000;
$jumlahProduk1 = 1;

$namaProduk2 = "Minyak Goreng 1L";
$hargaProduk2 = 18000;
$jumlahProduk2 = 2;

$namaProduk3 = "Gula 1kg";
$hargaProduk3 = 14000;
$jumlahProduk3 = 3;

$namaProduk4 = "Daging /kg";
$hargaProduk4 = 50000;
$jumlahProduk4 = 4;

$namaProduk5 = "Tepung /kg";
$hargaProduk5 = 17000;
$jumlahProduk5 = 5;

$namaProduk6 = "Mie Instan /dus";
$hargaProduk6 = 104000;
$jumlahProduk6 = 6;

$totalProduk1 = $hargaProduk1 * $jumlahProduk1;
$totalProduk2 = $hargaProduk2 * $jumlahProduk2;
$totalProduk3 = $hargaProduk3 * $jumlahProduk3;
$totalProduk4 = $hargaProduk4 * $jumlahProduk4;
$totalProduk5 = $hargaProduk5 * $jumlahProduk5;
$totalProduk6 = $hargaProduk6 * $jumlahProduk6;

$totalBelanja = $totalProduk1 + $totalProduk2 + $totalProduk3 + $totalProduk4 + $totalProduk5 + $totalProduk6;

$pajakPersen = 11;
$biayaPlastik = 400000;

$pajak = ($totalBelanja * $pajakPersen) / 100;
$totalAkhir = $totalBelanja + $pajak + $biayaPlastik;

echo "<h2>$namaToko</h2>";
echo "Nama Kasir: $namaKasir <br>";
echo "Lokasi: $lokasiToko <hr>";

echo "$namaProduk1 ($jumlahProduk1 x $hargaProduk1) = Rp $totalProduk1 <br>";
echo "$namaProduk2 ($jumlahProduk2 x $hargaProduk2) = Rp $totalProduk2 <br>";
echo "$namaProduk3 ($jumlahProduk3 x $hargaProduk3) = Rp $totalProduk3 <br>";
echo "$namaProduk4 ($jumlahProduk4 x $hargaProduk4) = Rp $totalProduk4 <br>";
echo "$namaProduk5 ($jumlahProduk5 x $hargaProduk5) = Rp $totalProduk5 <br>";
echo "$namaProduk6 ($jumlahProduk6 x $hargaProduk6) = Rp $totalProduk6 <br>";

echo "<hr>";

echo "Total Belanja: Rp $totalBelanja <br>";
echo "Pajak (11%): Rp $pajak <br>";
echo "Biaya Plastik: Rp $biayaPlastik <br>";
echo "<strong>Total Akhir: Rp $totalAkhir</strong>";
echo "<br>";

echo "<hr>";

echo "Tanggal Transaksi: $tanggalTransaksi <br>";
echo "Nomor Transaksi: $nomorTransaksi <br>";

?>