<?php
require_once 'config/koneksi.php';
require_once 'classes/Barang.php';
require_once 'classes/Transaksi.php';

$barang = new Barang($conn);
$transaksi = new Transaksi($conn);

$halaman = $_GET['page'] ?? 'dashboard';
$pesan = "";

// Menentukan halaman menggunakan switch-case
switch ($halaman) {
    case 'dashboard':
        $halaman = 'dashboard';
        break;

    case 'barang':
        $halaman = 'barang';
        break;

    case 'transaksi':
        $halaman = 'transaksi';
        break;

    case 'riwayat':
        $halaman = 'riwayat';
        break;

    default:
        $halaman = 'tidak_ditemukan';
        break;
}

// Tambah barang
if (isset($_POST['tambah_barang'])) {
    $nama = trim($_POST['nama_barang']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    if ($nama == "" || $harga <= 0 || $stok < 0) {
        $pesan = "Data barang tidak valid!";
    } else {
        $berhasil = $barang->tambahBarang($nama, $harga, $stok);
        $pesan = $berhasil ? "Barang berhasil ditambahkan!" : "Gagal menambahkan barang!";
    }
}

// Edit barang
if (isset($_POST['edit_barang'])) {
    $id = (int) $_POST['id_barang'];
    $nama = trim($_POST['nama_barang']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    if ($nama == "" || $harga <= 0 || $stok < 0) {
        $pesan = "Data barang tidak valid!";
    } else {
        $berhasil = $barang->editBarang($id, $nama, $harga, $stok);
        $pesan = $berhasil ? "Barang berhasil diedit!" : "Gagal mengedit barang!";
    }
}

// Hapus barang
if (isset($_POST['hapus_barang'])) {
    $id = (int) $_POST['id_barang'];
    $berhasil = $barang->hapusBarang($id);
    $pesan = $berhasil ? "Barang berhasil dihapus!" : "Gagal menghapus barang!";
}

// Proses transaksi
if (isset($_POST['proses_transaksi'])) {
    $id_barang = (int) $_POST['id_barang'];
    $jumlah = (int) $_POST['jumlah'];
    $bayar = (int) $_POST['bayar'];

    $pesan = $transaksi->tambahTransaksi(
        $id_barang,
        $jumlah,
        $bayar
    );
}

// Ambil data
$dataBarang = $barang->tampilkanBarang();
$dataTransaksi = $transaksi->riwayatTransaksi();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Minimarket</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <header>
        <h1>Kasir Minimarket</h1>
        <p>Sistem Informasi Penjualan Minimarket</p>
    </header>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="index.php?page=barang">Data Barang</a>
        <a href="index.php?page=transaksi">Transaksi</a>
        <a href="index.php?page=riwayat">Riwayat</a>
    </nav>

    <?php if ($pesan != ""): ?>
        <div class="content">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($halaman == 'dashboard'): ?>

        <section class="dashboard">
            <div class="card">
                <h3>Total Jenis Barang</h3>
                <h2><?= mysqli_num_rows($dataBarang) ?></h2>
            </div>

            <div class="card">
                <h3>Total Transaksi</h3>
                <h2><?= mysqli_num_rows($dataTransaksi) ?></h2>
            </div>
        </section>

        <section class="content">
            <h2>Selamat Datang!</h2>
            <p>Selamat datang di aplikasi Kasir Minimarket.</p>
            <p>Silakan pilih menu untuk mengelola barang dan transaksi.</p>
        </section>

    <?php elseif ($halaman == 'barang'): ?>

        <section class="content">
            <h2>Data Barang</h2>

            <h3>Tambah Barang</h3>

            <form method="POST">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" required>

                <label>Harga Barang</label>
                <input type="number" name="harga" min="1" required>

                <label>Stok Barang</label>
                <input type="number" name="stok" min="0" required>

                <button type="submit" name="tambah_barang">
                    Tambah Barang
                </button>
            </form>

            <h3>Daftar Barang</h3>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($dataBarang)): ?>

                <tr>
                    <td><?= $row['id_barang'] ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td>Rp <?= number_format($row['harga']) ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td>
                        <button type="button"
                            onclick="document.getElementById('edit<?= $row['id_barang'] ?>').style.display='block'">
                            Edit
                        </button>

                        <form method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                            <input type="hidden" name="id_barang"
                                value="<?= $row['id_barang'] ?>">

                            <button type="submit" name="hapus_barang">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                <tr id="edit<?= $row['id_barang'] ?>" style="display:none;">
                    <td colspan="5">
                        <h3>Edit Barang</h3>

                        <form method="POST">
                            <input type="hidden" name="id_barang"
                                value="<?= $row['id_barang'] ?>">

                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang"
                                value="<?= htmlspecialchars($row['nama_barang']) ?>" required>

                            <label>Harga Barang</label>
                            <input type="number" name="harga"
                                value="<?= $row['harga'] ?>" min="1" required>

                            <label>Stok Barang</label>
                            <input type="number" name="stok"
                                value="<?= $row['stok'] ?>" min="0" required>

                            <button type="submit" name="edit_barang">
                                Simpan Perubahan
                            </button>
                        </form>
                    </td>
                </tr>

                <?php endwhile; ?>

            </table>
        </section>

    <?php elseif ($halaman == 'transaksi'): ?>

        <?php $pilihanBarang = $barang->tampilkanBarang(); ?>

        <section class="content">
            <h2>Transaksi Penjualan</h2>

            <form method="POST">

                <label>Pilih Barang</label>
                <select name="id_barang" required>
                    <option value="">-- Pilih Barang --</option>

                    <?php while ($item = mysqli_fetch_assoc($pilihanBarang)): ?>
                        <?php if ($item['stok'] > 0): ?>
                            <option value="<?= $item['id_barang'] ?>">
                                <?= htmlspecialchars($item['nama_barang']) ?>
                                - Rp <?= number_format($item['harga']) ?>
                                (Stok: <?= $item['stok'] ?>)
                            </option>
                        <?php endif; ?>
                    <?php endwhile; ?>

                </select>

                <label>Jumlah Pembelian</label>
                <input type="number" name="jumlah" min="1" required>

                <label>Uang Pembayaran</label>
                <input type="number" name="bayar" min="0" required>

                <button type="submit" name="proses_transaksi">
                    Proses Transaksi
                </button>

            </form>
        </section>

    <?php elseif ($halaman == 'riwayat'): ?>

        <section class="content">
            <h2>Riwayat Transaksi</h2>

            <table>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Bayar</th>
                    <th>Kembalian</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($dataTransaksi)): ?>
                <tr>
                    <td><?= $row['id_transaksi'] ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td>Rp <?= number_format($row['total']) ?></td>
                    <td>Rp <?= number_format($row['bayar']) ?></td>
                    <td>Rp <?= number_format($row['kembalian']) ?></td>
                </tr>
                <?php endwhile; ?>

            </table>
        </section>

    <?php else: ?>

        <section class="content">
            <h2>Halaman tidak ditemukan</h2>
        </section>

    <?php endif; ?>

</div>

</body>
</html>