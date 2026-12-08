<?php
// Opsional: jalankan sekali di browser untuk membuat tabel yang belum ada.
// Ubah $namaDb jika database kamu bukan "dbakademik1" (harus sama dengan inc/Koneksi.php).
$namaDb = "dbakademik1";

try {
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$namaDb`");
    $pdo->exec("USE `$namaDb`");

    $pdo->exec("CREATE TABLE IF NOT EXISTS tb_mhsw (
        mhsw_id INT(11) NOT NULL AUTO_INCREMENT,
        mhsw_nim VARCHAR(25) NOT NULL,
        mhsw_nama VARCHAR(100) NOT NULL,
        mhsw_alamat TEXT DEFAULT NULL,
        PRIMARY KEY(mhsw_id),
        UNIQUE KEY(mhsw_nim)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS tb_dosen (
        dosen_id INT(11) NOT NULL AUTO_INCREMENT,
        dosen_nip VARCHAR(25) NOT NULL,
        dosen_nama VARCHAR(100) NOT NULL,
        dosen_golongan VARCHAR(100) DEFAULT NULL,
        PRIMARY KEY(dosen_id),
        UNIQUE KEY(dosen_nip)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS tb_matakuliah (
        matkul_id INT(11) NOT NULL AUTO_INCREMENT,
        matkul_kode VARCHAR(25) NOT NULL,
        matkul_nama VARCHAR(100) NOT NULL,
        matkul_sks TINYINT(3) NOT NULL,
        matkul_semester TINYINT(3) NOT NULL,
        PRIMARY KEY(matkul_id),
        UNIQUE KEY(matkul_kode)
    )");

    echo "<h3>Berhasil.</h3><p>Tabel di database " . htmlspecialchars($namaDb) . ":</p><ul>";
    foreach ($pdo->query("SHOW TABLES") as $r) {
        echo "<li>" . htmlspecialchars($r[0]) . "</li>";
    }
    echo "</ul><p><a href='index.php'>Ke aplikasi</a></p>";
} catch (PDOException $e) {
    echo "<h3>Gagal:</h3><pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
