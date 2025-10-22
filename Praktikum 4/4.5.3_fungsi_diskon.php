<!DOCTYPE html>
<html>
<head>
    <title>Hitung Diskon dengan Fungsi</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; }
        .input-group { margin-bottom: 10px; }
        .input-group label { display: inline-block; width: 120px; }
        h3 { border-bottom: 2px solid #eee; padding-bottom: 5px; }
        table { width: 100%; }
        table td { padding: 3px 0; }
    </style>
</head>
<body>

<?php

function hitungTotalPembayaran($harga_satuan, $jumlah_barang, $is_member) {
    $total_pembelian = $harga_satuan * $jumlah_barang;
    $diskon_persen = 0;
    $batas_diskon = 100000;

    if ($is_member) {
        if ($total_pembelian > $batas_diskon) {
            $diskon_persen = 0.20;
        } else {
            $diskon_persen = 0.10;
        }
    } else {
        if ($total_pembelian > $batas_diskon) {
            $diskon_persen = 0.10;
        }
    }

    $nilai_diskon = $total_pembelian * $diskon_persen;
    $total_bayar = $total_pembelian - $nilai_diskon;

    return [
        'harga_satuan' => $harga_satuan,
        'jumlah_barang' => $jumlah_barang,
        'is_member' => $is_member,
        'total_pembelian' => $total_pembelian,
        'diskon_persen' => $diskon_persen,
        'nilai_diskon' => $nilai_diskon,
        'total_bayar' => $total_bayar
    ];
}

$hasil = null;

if (isset($_POST['submit'])) {
    $harga = (float)$_POST['harga'];
    $jumlah = (int)$_POST['jumlah'];
    $member = isset($_POST['member']) && $_POST['member'] == 'yes';
    
    $hasil = hitungTotalPembayaran($harga, $jumlah, $member);
}
?>

<div class="container">
    <h3>Hitung Diskon</h3>
    <form method="post" action="">
        <div class="input-group">
            <label for="harga">Harga Satuan</label>
            : <input type="number" id="harga" name="harga" value="<?php echo isset($_POST['harga']) ? $_POST['harga'] : ''; ?>" required>
        </div>
        <div class="input-group">
            <label for="jumlah">Jumlah Barang</label>
            : <input type="number" id="jumlah" name="jumlah" value="<?php echo isset($_POST['jumlah']) ? $_POST['jumlah'] : ''; ?>" required>
        </div>
        <div class="input-group">
            <label>Member</label>
            : <input type="checkbox" name="member" value="yes" <?php echo isset($_POST['member']) && $_POST['member'] == 'yes' ? 'checked' : ''; ?>> Yes
        </div>
        <button type="submit" name="submit">submit</button>
        <button type="reset" name="batal">batal</button>
    </form>

    <?php
    if ($hasil) {
        echo "<br><h3>Total Pembayaran adalah</h3>";
        echo "<table>";
        echo "<tr><td>Harga Satuan</td><td>:</td><td>" . number_format($hasil['harga_satuan']) . "</td></tr>";
        echo "<tr><td>Jumlah Barang</td><td>:</td><td>" . $hasil['jumlah_barang'] . "</td></tr>";
        echo "<tr><td>Member</td><td>:</td><td>" . ($hasil['is_member'] ? "yes" : "no") . "</td></tr>";
        echo "<tr><td>Total Pembelian</td><td>:</td><td>" . number_format($hasil['total_pembelian']) . "</td></tr>";
        echo "<tr><td>Diskon (" . ($hasil['diskon_persen'] * 100) . "%)</td><td>:</td><td>" . number_format($hasil['nilai_diskon']) . "</td></tr>";
        echo "<tr><td><b>Total Bayar</b></td><td>:</td><td><b>" . number_format($hasil['total_bayar']) . "</b></td></tr>";
        echo "</table>";
    }
    ?>
</div>

</body>
</html>