<?php

class Barang {

    private $conn;

    public function __construct($database) {
        $this->conn = $database;
    }

    // Menampilkan semua barang
    public function tampilkanBarang() {
        $query = mysqli_query($this->conn, "SELECT * FROM barang ORDER BY id_barang DESC");
        return $query;
    }

    // Menambahkan barang
    public function tambahBarang($nama, $harga, $stok) {
        $query = mysqli_prepare(
            $this->conn,
            "INSERT INTO barang (nama_barang, harga, stok) VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($query, "sii", $nama, $harga, $stok);
        return mysqli_stmt_execute($query);
    }

    // Mengedit barang
    public function editBarang($id, $nama, $harga, $stok) {
        $query = mysqli_prepare(
            $this->conn,
            "UPDATE barang SET nama_barang=?, harga=?, stok=? WHERE id_barang=?"
        );

        mysqli_stmt_bind_param($query, "siii", $nama, $harga, $stok, $id);
        return mysqli_stmt_execute($query);
    }

    // Menghapus barang
    public function hapusBarang($id) {
        $query = mysqli_prepare(
            $this->conn,
            "DELETE FROM barang WHERE id_barang=?"
        );

        mysqli_stmt_bind_param($query, "i", $id);
        return mysqli_stmt_execute($query);
    }
}

?>