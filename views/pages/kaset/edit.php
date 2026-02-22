<?php
require_once 'views/components/alert.php';
require_once 'views/components/card.php';
require_once 'views/components/form_elements.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>window.location='?pg=kaset&fl=list'</script>";

    exit;
}

// Fetch Asset
$stmt = $pdo->prepare("SELECT * FROM aset WHERE id_aset = ?");
$stmt->execute([$id]);
$asset = $stmt->fetch();
if (!$asset) {
    echo "<script>window.location='?pg=kaset&fl=list'</script>";

    exit;
}

// Fetch Categories & Locations (Same as tambah)
$stmtKat = $pdo->query("SELECT * FROM kategori_aset ORDER BY nama_kategori ASC");
$kat_options = [];
foreach($stmtKat->fetchAll() as $k) $kat_options[$k['id_kategori']] = $k['nama_kategori'];

$stmtLoc = $pdo->query("SELECT * FROM lokasi_aset ORDER BY nama_lokasi ASC");
$loc_options = [];
foreach($stmtLoc->fetchAll() as $l) $loc_options[$l['id_lokasi']] = $l['nama_lokasi'];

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

    // Check unique code (excluding current)
    $stmtCek = $pdo->prepare("SELECT COUNT(*) FROM aset WHERE kode_aset = ? AND id_aset != ?");
    $stmtCek->execute([$kode_aset, $id]);
    if ($stmtCek->fetchColumn() > 0) $errors[] = "Kode Aset sudah digunakan.";

    // Image Upload
    $img_path = $asset['img'];
    if (isset($_FILES['img']) && $_FILES['img']['name'] !== '') {
        if ($_FILES['img']['error'] === UPLOAD_ERR_OK) {
            $base_dir = dirname(__DIR__, 3);
            $upload_path = '/assets/img/assets_uploads/';
            $full_upload_dir = $base_dir . $upload_path;

            if (!is_dir($full_upload_dir)) {
                mkdir($full_upload_dir, 0777, true);
            }
            
            if (!is_writable($full_upload_dir)) {
                $errors[] = "Folder '$upload_path' tidak dapat ditulis. Pastikan permission folder adalah 777.";
            } else {
                $ext = strtolower(pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                
                if (in_array($ext, $allowed)) {
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $target_file = $full_upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['img']['tmp_name'], $target_file)) {
                        // Delete old image if exists
                        if ($img_path && file_exists($base_dir . '/' . $img_path)) {
                            unlink($base_dir . '/' . $img_path);
                        }
                        $img_path = 'assets/img/assets_uploads/' . $filename;
                    } else {
                        $errors[] = "Gagal memindahkan file. Cek error log server.";
                    }
                } else {
                    $errors[] = "Format file tidak didukung.";
                }
            }
        } else {
            $errors[] = "Terjadi kesalahan saat upload gambar (Error Code: " . $_FILES['img']['error'] . ").";
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE aset SET kode_aset=?, nama_aset=?, id_kategori=?, id_lokasi=?, spesifikasi=?, img=?, status_aset=?, kondisi_aset=?, harga_perolehan=?, tgl_perolehan=? WHERE id_aset=?");
        $stmt->execute([$kode_aset, $nama_aset, $id_kategori, $id_lokasi, $spesifikasi, $img_path, $status_aset, $kondisi_aset, $harga, $tgl, $id]);
        $success = true;
        
        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM aset WHERE id_aset = ?");
        $stmt->execute([$id]);
        $asset = $stmt->fetch();
    }
}

renderCardStart('Edit Aset: ' . $asset['nama_aset']);

if ($errors) renderAlert('danger', $errors);
if ($success) renderAlert('success', ["Aset berhasil diperbarui."]);
?>

<form method="POST" enctype="multipart/form-data">
    <div class="row">
        <?php 
        renderInput('Kode Aset', 'kode_aset', 'text', $asset['kode_aset'], true);
        renderInput('Nama Aset', 'nama_aset', 'text', $asset['nama_aset'], true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Kategori', 'id_kategori', $kat_options, $asset['id_kategori'], true);
        renderSelect('Lokasi', 'id_lokasi', $loc_options, $asset['id_lokasi'], true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderSelect('Status Aset', 'status_aset', [
            'Tersedia' => 'Tersedia',
            'Dipinjam' => 'Dipinjam',
            'Maintenance' => 'Maintenance',
            'Dihapuskan' => 'Dihapuskan'
        ], $asset['status_aset'], true);
        
        renderSelect('Kondisi Aset', 'kondisi_aset', [
            'Sangat Baik' => 'Sangat Baik',
            'Baik' => 'Baik',
            'Rusak Ringan' => 'Rusak Ringan',
            'Rusak Berat' => 'Rusak Berat'
        ], $asset['kondisi_aset'], true);
        ?>
    </div>

    <div class="row">
        <?php 
        renderInput('Harga Perolehan', 'harga_perolehan', 'number', $asset['harga_perolehan'] ?? '', false);
        renderInput('Tanggal Perolehan', 'tgl_perolehan', 'date', $asset['tgl_perolehan'] ?? '');
        ?>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-bold text-secondary">Spesifikasi</label>
        <textarea name="spesifikasi" class="form-control shadow-none" rows="3"><?= htmlspecialchars($asset['spesifikasi'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <div class="row align-items-center">
            <div class="col-md-10">
                <?php renderInput('Ubah Foto Aset', 'img', 'file', '', false, ['col' => 'col-md-12']); ?>
            </div>
            <?php if ($asset['img']): ?>
            <div class="col-md-2 mt-3">
                <div class="rounded-3 overflow-hidden border" style="width: 80px; height: 80px;">
                    <img src="<?= $asset['img'] ?>" class="w-100 h-100 object-fit-cover">
                </div>
                <div class="small text-muted mt-1">Foto Saat Ini</div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php renderSubmitButton('Simpan Perubahan', '?pg=kaset&fl=list'); ?>

</form>

<?php renderCardEnd(); ?>
