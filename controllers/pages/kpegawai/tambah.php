<?php
// Controller: kpegawai/tambah
// Proses tambah pegawai baru (Default role Staff, username random)

$errors = [];
$success = false;
$generated_username = '';

// Fungsi generate username random
function generateRandomUsername($nama) {
    // Ambil kata pertama dari nama, lowercase, hilangkan spasi/karakter khusus
    $base = strtolower(preg_replace('/[^a-zA-Z]/', '', explode(' ', trim($nama))[0]));
    if (strlen($base) < 3) $base = 'user';
    // Tambahkan angka random 4 digit
    return $base . rand(1000, 9999);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap  = trim($_POST['nama_lengkap']);
    $password      = $_POST['password'];
    $gender        = $_POST['gender'];
    $no_hp         = trim($_POST['no_hp']);
    $tempat_lahir  = trim($_POST['tempat_lahir']);
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $alamat        = trim($_POST['alamat']);

    // Default role Staff (id_role = 5)
    $id_role_default = 5;

    // Validasi
    if (!$nama_lengkap) $errors[] = "Nama Lengkap wajib diisi.";
    if (!$password)     $errors[] = "Password wajib diisi.";
    if (!$gender)       $errors[] = "Gender wajib dipilih.";

    if (empty($errors)) {
        // Generate username unik
        $username = generateRandomUsername($nama_lengkap);

        // Pastikan username unik di database
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ?");
        $stmt->execute([$username]);
        while ($stmt->fetchColumn() > 0) {
            $username = generateRandomUsername($nama_lengkap);
            $stmt->execute([$username]);
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO pegawai (id_role, nama_lengkap, username, password, gender, tempat_lahir, tanggal_lahir, alamat, no_hp) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $id_role_default,
            $nama_lengkap,
            $username,
            $hashed_password,
            $gender,
            $tempat_lahir ?: null,
            $tanggal_lahir ?: null,
            $alamat ?: null,
            $no_hp ?: null
        ]);

        $generated_username = $username;
        $success = true;
    }
}
?>