<?php
// ============================
// 1. Ambil list role untuk dropdown
// ============================
$stmtRoles = $pdo->query("SELECT * FROM roles ORDER BY id_role ASC");
$allRoles = $stmtRoles->fetchAll(PDO::FETCH_ASSOC);

// ============================
// 2. Ambil pegawai STAFF (id_role = 5) -> bisa dipromosikan
// ============================
$stmtStaff = $pdo->prepare("
    SELECT p.id_pegawai, p.nama_lengkap, p.username, r.nama_role
    FROM pegawai p
    JOIN roles r ON p.id_role = r.id_role
    WHERE p.id_role = 5
    ORDER BY p.nama_lengkap ASC
");
$stmtStaff->execute();
$staffList = $stmtStaff->fetchAll(PDO::FETCH_ASSOC);

// ============================
// 3. Ambil list pengelola (id_role != 1) + data lengkap untuk edit
// ============================
$stmtPengelola = $pdo->prepare("
    SELECT p.id_pegawai, p.nama_lengkap, p.username, p.gender, p.no_hp, p.email, p.id_role, r.nama_role
    FROM pegawai p
    JOIN roles r ON p.id_role = r.id_role
    WHERE p.id_role != 5
    ORDER BY p.nama_lengkap ASC
");
$stmtPengelola->execute();
$pengelolaList = $stmtPengelola->fetchAll(PDO::FETCH_ASSOC);


// ============================
// PROSES EDIT ROLE (ubah level akses saja)
// ============================
if (isset($_POST['edit_role'])) {

    $pegawaiId  = $_POST['pegawai_id'] ?? null;
    $idRoleBaru = $_POST['id_role'] ?? null;

    if ($pegawaiId && $idRoleBaru) {
        $update = $pdo->prepare("
            UPDATE pegawai 
            SET id_role = ? 
            WHERE id_pegawai = ?
        ");
        $update->execute([$idRoleBaru, $pegawaiId]);

        echo "<script>location.href='?pg=kpengelola&fl=list';</script>";
        exit;
    }
}


// ============================
// PROSES HAPUS ROLE (balikin ke STAFF id_role=1)
// ============================
if (isset($_POST['hapus_role'])) {

    $id = $_POST['pegawai_id'] ?? null;

    if ($id) {
        $reset = $pdo->prepare("
            UPDATE pegawai 
            SET id_role = 5
            WHERE id_pegawai = ?
        ");
        $reset->execute([$id]);

        echo "<script>location.href='?pg=kpengelola&fl=list';</script>";
        exit;
    }
}


// ============================
// PROSES ASSIGN ROLE
// ============================
if (isset($_POST['assign'])) {

    $pegawaiId = $_POST['pegawai_id'] ?? null;
    $idRoleBaru = $_POST['id_role'] ?? null;

    if ($pegawaiId && $idRoleBaru) {

        $update = $pdo->prepare("
            UPDATE pegawai 
            SET id_role = ? 
            WHERE id_pegawai = ?
        ");
        $update->execute([$idRoleBaru, $pegawaiId]);

        echo "<script>location.href='?pg=kpengelola&fl=list';</script>";
        exit;
    }
}
?>