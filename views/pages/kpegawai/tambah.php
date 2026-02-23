<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Fetch Roles for dropdown
$stmtRoles = $pdo->query("SELECT * FROM roles ORDER BY nama_role ASC");
$roles_raw = $stmtRoles->fetchAll();
$roles_options = [];
foreach($roles_raw as $r) {
    $roles_options[$r['id_role']] = $r['nama_role'];
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username     = trim($_POST['username']);
    $password     = $_POST['password'];
    $gender       = $_POST['gender'];
    $id_role      = $_POST['id_role'];
    $no_hp        = trim($_POST['no_hp']);
    $email        = trim($_POST['email']);

    if (!$nama_lengkap) $errors[] = "Nama Lengkap wajib diisi.";
    if (!$username)     $errors[] = "Username wajib diisi.";
    if (!$password)     $errors[] = "Password wajib diisi.";
    if (!$id_role)      $errors[] = "Role wajib dipilih.";
    if (!$gender)       $errors[] = "Gender wajib dipilih.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pegawai WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username sudah digunakan.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO pegawai (id_role, nama_lengkap, username, password, gender, no_hp, email) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id_role, $nama_lengkap, $username, $password, $gender, $no_hp, $email]);
        $success = true;
    }
}

renderCardStart('Tambah Pegawai');

if ($errors) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Pegawai berhasil ditambahkan.',
        [
            [
                'label' => 'Kembali ke daftar',
                'url' => '?pg=kpegawai&fl=list'
            ]
        ]
    );
}
?>

<form method="POST">
    <div class="row">
        <?php 
        renderInput('Nama Lengkap', 'nama_lengkap', 'text', $_POST['nama_lengkap'] ?? '', true);
        renderInput('Username', 'username', 'text', $_POST['username'] ?? '', true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Password', 'password', 'password', '', true);
        renderSelect('Role', 'id_role', $roles_options, $_POST['id_role'] ?? '', true, ['placeholder' => '-- Pilih Role --']);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Gender', 'gender', ['L' => 'Laki-laki', 'P' => 'Perempuan'], $_POST['gender'] ?? '', true, ['placeholder' => '-- Pilih Gender --']);
        renderInput('No. HP', 'no_hp', 'text', $_POST['no_hp'] ?? '');
        ?>
    </div>

    <div class="mb-0">
        <?php renderInput('Email', 'email', 'email', $_POST['email'] ?? '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Pegawai', '?pg=kpegawai&fl=list'); ?>
</form>

<?php renderCardEnd(); ?>