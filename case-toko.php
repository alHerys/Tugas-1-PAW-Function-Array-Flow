
<!-- Deklarasi PHP untuk function format harga rupiah -->
<?php
function FormatRupiah($harga)
{
    // Mengembalikan Harga dengan format pemisah titik, dengan Rp, dan tanpa desimal.
    return "Rp " . number_format($harga, 0, ",", ".");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Toko Sederhana</title>

    <!-- CSS untuk Tabel dan body-->
    <style>

        table {
            border-collapse: collapse;
            width: 30%;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: lightgrey;
        }
    </style>
</head>

<body>

    <!-- Bagian Daftar Barang -->
    <h3>Daftar barang</h3>
    <div>

        <!-- Bagian ini akan menampilkan barang dengan tabel -->
        <table>
            <tr>
                <th>No.</th>
                <th>Barang</th>
                <th>Harga</th>
            </tr>

            <!-- Masuk ke PHP untuk cetak baris setelah header -->
            <?php
            $barang = [
                "Shampoo" => 25000,
                "Sabun" => 15000,
                "Kue" => 50000,
                "Gula" => 3000,
            ];

            $nomor = 1; // Nomor untuk tabel

            // Output dengan format tabel
            foreach ($barang as $nama => $harga) {
                echo "<tr>";
                echo "<td>" . $nomor . "</td>";
                echo "<td>" . $nama . "</td>";
                echo "<td>" . FormatRupiah($harga) . "</td>";
                echo "</tr>";
                $nomor++; // Nomor di increment
            }
            ?>
        </table>

    </div>

    <!-- Bagian Keranjang Belanja -->
    <h3>Keranjang Belanja</h3>
    <div>

        <table>
            <tr>
                <th>No.</th>
                <th>Barang</th>
                <th>Jumlah</th>
            </tr>

            <!-- Masuk ke PHP untuk baris setelah header -->
            <?php
            $keranjangBelanja = [
                "Shampoo" => 10,
                "Sabun" => 3,
                "Kue" => 5,
                "Gula" => 7,
            ];

            $nomor = 1;
            $totalBarang = 0; // Total barang untuk bagian akhir tabel

            foreach ($keranjangBelanja as $nama => $jumlah) {
                echo "<tr>";
                echo "<td>" . $nomor . "</td>";
                echo "<td>" . $nama . "</td>";
                echo "<td>" . $jumlah . "</td>";
                echo "</tr>";
                $nomor++;
                $totalBarang += $jumlah;
            }
            ?>

            <tr style="background-color:lightgrey">
                <td></td>
                <td></td>
                <!-- Masuk ke PHP untuk total barang -->
                <?php
                echo "<td>" . $totalBarang . "</td>"
                ?>
            </tr>
        </table>

        <!-- Masuk ke PHP untuk Function HitungTotal dan output Total Belanja -->
        <?php
        function HitungTotal($keranjangBelanja, $daftarBarang)
        {
            $total = 0; // Mula-mula set total ke 0

            foreach ($keranjangBelanja as $nama => $jumlah) {
                if (isset($daftarBarang[$nama])) {
                    $subtotal = $daftarBarang[$nama] * $jumlah; // Mengambil subtotal dengan harga satuan x jumlah
                    $total += $subtotal; // Jumlahkan total dengan subtotal
                }
            }

            return $total; // Mengembalikan nilai total
        }

        $totalBelanja = HitungTotal($keranjangBelanja, $barang);
        echo "<p> Total Biaya Belanja Kamu: " . FormatRupiah($totalBelanja) . "</p>";

        ?>

        <!-- Garis horizontal -->
        <hr> 

        <!-- Masuk ke PHP untuk cek apakah total belanja dapat memperoleh diskon -->
        <?php

        if ($totalBelanja > 100000) {
            $diskon = $totalBelanja * 0.1;
            $totalBayar = $totalBelanja - $diskon;
            echo "<p> Selamat, karena pembelian kamu diatas Rp 100.000 </p>";
            echo "<p> Anda mendapatkan diskon 10% </p>";
        } else {
            $totalBayar = $totalBelanja;
        }

        echo "<p> Total yang Harus Dibayar ----> " . FormatRupiah($totalBayar) . "</p>";
        ?>
    </div>
</body>

</html>