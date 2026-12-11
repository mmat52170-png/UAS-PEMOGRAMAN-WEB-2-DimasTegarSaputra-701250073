<?php

class Transaksi {

    private $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    // Memproses transaksi penjualan
    public function tambahTransaksi($id_barang, $jumlah, $bayar) {

        if ($id_barang <= 0 || $jumlah <= 0 || $bayar <= 0) {
             return "Data transaksi tidak valid!";
           }

        mysqli_begin_transaction($this->conn);

        try {
            $query = mysqli_prepare(
                $this->conn,
                "SELECT nama_barang, harga, stok FROM barang WHERE id_barang = ? FOR UPDATE"
            );

            mysqli_stmt_bind_param($query, "i", $id_barang);
            mysqli_stmt_execute($query);
            $hasil = mysqli_stmt_get_result($query);
            $barang = mysqli_fetch_assoc($hasil);

            if (!$barang) {
                throw new Exception("Barang tidak ditemukan!");
            }

            if ($jumlah > $barang['stok']) {
                throw new Exception("Stok barang tidak mencukupi!");
            }

            $total = $barang['harga'] * $jumlah;

            if ($bayar < $total) {
                throw new Exception("Uang pembayaran kurang!");
            }

            $kembalian = $bayar - $total;

            $query = mysqli_prepare(
                $this->conn,
                "INSERT INTO transaksi (total, bayar, kembalian) VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param($query, "iii", $total, $bayar, $kembalian);
            mysqli_stmt_execute($query);

            $id_transaksi = mysqli_insert_id($this->conn);

            $query = mysqli_prepare(
                $this->conn,
                "INSERT INTO detail_transaksi (id_transaksi, id_barang, jumlah, subtotal) VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $query, "iiii",
                $id_transaksi, $id_barang, $jumlah, $total
            );
            mysqli_stmt_execute($query);

            $query = mysqli_prepare(
                $this->conn,
                "UPDATE barang SET stok = stok - ? WHERE id_barang = ?"
            );

            mysqli_stmt_bind_param($query, "ii", $jumlah, $id_barang);
            mysqli_stmt_execute($query);

            mysqli_commit($this->conn);

            return "Transaksi berhasil! Kembalian: Rp " . number_format($kembalian);

        } catch (Exception $e) {
            mysqli_rollback($this->conn);
            return $e->getMessage();
        }
    }

    // Menampilkan riwayat transaksi
    public function riwayatTransaksi() {
        return mysqli_query(
            $this->conn,
            "SELECT * FROM transaksi ORDER BY id_transaksi DESC"
        );
    }
}

?>