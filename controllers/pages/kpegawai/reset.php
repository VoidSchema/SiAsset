<?php
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='alert alert-danger'>ID pegawai tidak valid.</div>";
    exit;
}

$stmt = $pdo->prepare("SELECT id_pegawai, nama_lengkap, username FROM pegawai WHERE id_pegawai = ?");
$stmt->execute([$id]);
$pegawai = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pegawai) {
    echo "<div class='alert alert-danger'>Pegawai tidak ditemukan.</div>";
    exit;
}

$passwordBaru = $_POST['passwordBaru'] ?? null;
$sukses = false;

if (isset($_POST['simpan'])) {

    if (!$passwordBaru) {
        echo "<div class='alert alert-danger'>Password belum dibuat!</div>";
    } else {

        // Menggunakan password_hash untuk keamanan
        $hashedPassword = password_hash($passwordBaru, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE pegawai SET password = ? WHERE id_pegawai = ?");
        $update->execute([$hashedPassword, $pegawai['id_pegawai']]);

        $sukses = true;
    }
}
?>