<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

// Fetch Categories
$stmtKat = $pdo->query("SELECT * FROM kategori_aset ORDER BY nama_kategori ASC");
$kat_raw = $stmtKat->fetchAll();
$kat_options = [];
foreach($kat_raw as $k) $kat_options[$k['id_kategori']] = $k['nama_kategori'];

// Fetch Locations
$stmtLoc = $pdo->query("SELECT * FROM lokasi_aset ORDER BY nama_lokasi ASC");
$loc_raw = $stmtLoc->fetchAll();
$loc_options = [];
foreach($loc_raw as $l) $loc_options[$l['id_lokasi']] = $l['nama_lokasi'];

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_aset   = trim($_POST['kode_aset']);
    $nama_aset   = trim($_POST['nama_aset']);
    $id_kategori = $_POST['id_kategori'];
    $id_lokasi   = $_POST['id_lokasi'];
    $spesifikasi = trim($_POST['spesifikasi']);
    $status_aset = $_POST['status_aset'];
    $kondisi_aset = $_POST['kondisi_aset'];
    $harga       = $_POST['harga_perolehan'];
    $tgl         = $_POST['tgl_perolehan'];

    // Validation
    if (!$kode_aset) $errors[] = "Kode Aset wajib diisi.";
    if (!$nama_aset) $errors[] = "Nama Aset wajib diisi.";

    // Check unique code
    $stmtCek = $pdo->prepare("SELECT COUNT(*) FROM aset WHERE kode_aset = ?");
    $stmtCek->execute([$kode_aset]);
    if ($stmtCek->fetchColumn() > 0) $errors[] = "Kode Aset sudah digunakan.";

    // Handle Image Upload
    $img_path = null;
    if (isset($_FILES['img']) && $_FILES['img']['name'] !== '') {
        if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
            $base_dir = dirname(__DIR__, 3); // Get project root
            $upload_path = '/assets/img/assets_uploads/';
            $full_upload_dir = $base_dir . $upload_path;
            
            if (!is_dir($full_upload_dir)) {
                mkdir($full_upload_dir, 0777, true);
            }
            
            if (!is_writable($full_upload_dir)) {
                $errors[] = "Folder '$upload_path' tidak dapat ditulis. (Path: $full_upload_dir). Pastikan permission folder adalah 777.";
            } else {
                $ext = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                
                if (in_array($ext, $allowed)) {
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $target_file = $full_upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['img']['tmp_name'], $target_file)) {
                        $img_path = 'assets/img/assets_uploads/' . $filename; // Path for database
                    } else {
                        $errors[] = "Gagal memindahkan file ke $target_file. Cek error log server.";
                    }
                } else {
                    $errors[] = "Format file tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.";
                }
            }
        } else {
            $upload_errors = [
                UPLOAD_ERR_INI_SIZE   => 'Ukuran file melampaui batas Maksimum (upload_max_filesize di php.ini).',
                UPLOAD_ERR_FORM_SIZE  => 'Ukuran file melampaui batas yang ditentukan form.',
                UPLOAD_ERR_PARTIAL    => 'File hanya terupload sebagian.',
                UPLOAD_ERR_NO_FILE    => 'Tidak ada file yang dipilih.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary server tidak ada.',
                UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk server.',
                UPLOAD_ERR_EXTENSION  => 'Upload dihentikan oleh extension PHP.',
            ];
            $errors[] = $upload_errors[$_FILES['img']['error']] ?? "Error upload tidak diketahui.";
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO aset (kode_aset, nama_aset, id_kategori, id_lokasi, spesifikasi, img, status_aset, kondisi_aset, harga_perolehan, tgl_perolehan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kode_aset, $nama_aset, $id_kategori, $id_lokasi, $spesifikasi, $img_path, $status_aset, $kondisi_aset, $harga, $tgl]);
        $success = true;
    }
}

renderCardStart('Tambah Aset Baru');

if ($errors) renderAlert('danger', $errors);
if ($success) {
    renderAlert(
        'success',
        'Aset berhasil ditambahkan.',
        [
            [
                'label' => 'Kembali ke daftar',
                'url'   => '?pg=kaset&fl=list'
            ]
        ]
    );
}
?>

<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <?php 
        renderInput('Kode Aset', 'kode_aset', 'text', $_POST['kode_aset'] ?? '', true, ['placeholder' => 'AST-001']);
        renderInput('Nama Aset', 'nama_aset', 'text', $_POST['nama_aset'] ?? '', true, ['placeholder' => 'Laptop MacBook Air M2']);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Kategori', 'id_kategori', $kat_options, $_POST['id_kategori'] ?? '', true);
        renderSelect('Lokasi', 'id_lokasi', $loc_options, $_POST['id_lokasi'] ?? '', true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Status Aset', 'status_aset', [
            'Tersedia' => 'Tersedia',
            'Dipinjam' => 'Dipinjam',
            'Maintenance' => 'Maintenance',
            'Dihapuskan' => 'Dihapuskan'
        ], $_POST['status_aset'] ?? 'Tersedia', true);
        
        renderSelect('Kondisi Aset', 'kondisi_aset', [
            'Sangat Baik' => 'Sangat Baik',
            'Baik' => 'Baik',
            'Rusak Ringan' => 'Rusak Ringan',
            'Rusak Berat' => 'Rusak Berat'
        ], $_POST['kondisi_aset'] ?? 'Baik', true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Harga Perolehan', 'harga_perolehan', 'number', $_POST['harga_perolehan'] ?? '', false, ['placeholder' => '0']);
        renderInput('Tanggal Perolehan', 'tgl_perolehan', 'date', $_POST['tgl_perolehan'] ?? '');
        ?>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold text-secondary">Spesifikasi</label>
        <textarea name="spesifikasi" class="form-control shadow-none" rows="3"><?= htmlspecialchars($_POST['spesifikasi'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <?php renderInput('Foto Aset', 'img', 'file', '', false, ['col' => 'col-md-12']); ?>
    </div>

    <?php renderSubmitButton('Simpan Aset', '?pg=kaset&fl=list'); ?>
</form>


<?php renderCardEnd(); ?>
