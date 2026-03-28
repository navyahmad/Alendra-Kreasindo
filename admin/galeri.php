<?php
include 'auth_check.php';
include '../includes/db.php';

// --- LOGIKA UPLOAD GALERI ---
if (isset($_POST['upload_gallery'])) {
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    
    $filename = $_FILES['image']['name'];
    $file_size = $_FILES['image']['size'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // 1. Tentukan Ekstensi yang Diperbolehkan
    $allowed_ext = array('png', 'jpg', 'jpeg', 'webp');

    // 2. Validasi Ekstensi
    if (!in_array($ext, $allowed_ext)) {
        header("Location: galeri.php?status=invalid_type");
        exit();
    }

    // 3. Validasi Ukuran (Opsional: Maksimal 2MB)
    if ($file_size > 2000000) {
        header("Location: galeri.php?status=too_large");
        exit();
    }

    // Nama unik (Hash + Timestamp)
    $unique_name = uniqid() . '_' . time() . '.' . $ext;

    // Pastikan folder gallery sudah ada
    if (!is_dir('../assets/uploads/gallery/')) {
        mkdir('../assets/uploads/gallery/', 0777, true);
    }

    if (move_uploaded_file($tmp_name, '../assets/uploads/gallery/' . $unique_name)) {
        mysqli_query($conn, "INSERT INTO gallery (image, caption) VALUES ('$unique_name', '$caption')");
        header("Location: galeri.php?status=success");
        exit();
    }
}

// --- LOGIKA HAPUS GALERI ---
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $res = mysqli_query($conn, "SELECT image FROM gallery WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);
    if ($data) {
        if (file_exists('../assets/uploads/gallery/' . $data['image'])) {
            unlink('../assets/uploads/gallery/' . $data['image']);
        }
        mysqli_query($conn, "DELETE FROM gallery WHERE id = '$id'");
    }
    header("Location: galeri.php?status=deleted");
    exit();
}

$gallery = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Galeri | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .gallery-item {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            transition: 0.3s;
        }
        .gallery-item:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .gallery-img { width: 100%; height: 200px; object-fit: cover; }
        .gallery-info { padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .gallery-info p { font-size: 0.9rem; color: #64748b; margin: 0; font-weight: 500; }
        .btn-delete-gal { color: #ef4444; cursor: pointer; background: none; border: none; font-size: 1.1rem; }
        
        /* Notifikasi */
        .alert-gal { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 600; }
        .alert-danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        
        @media (max-width: 768px) {
            .form-gallery { grid-template-columns: 1fr !important; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <div class="header-title">
            <h1>Galeri Kegiatan</h1>
            <p>Kelola dokumentasi proyek dan kegiatan CV Alendra Kreasindo.</p>
        </div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'invalid_type'): ?>
            <div class="alert-gal alert-danger">Format file tidak didukung! Gunakan JPG, PNG, atau WebP.</div>
        <?php endif; ?>

        <div class="card" style="margin-top: 30px;">
            <form action="" method="POST" enctype="multipart/form-data" class="form-gallery" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 15px; align-items: end;">
                <div>
                    <label style="display:block; margin-bottom:5px; font-weight:600;">Pilih Foto</label>
                    <input type="file" name="image" class="form-control" required accept=".png, .jpg, .jpeg, .webp" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <div>
                    <label style="display:block; margin-bottom:5px; font-weight:600;">Keterangan</label>
                    <input type="text" name="caption" class="form-control" placeholder="Contoh: Pengiriman Palet Jakarta" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px;">
                </div>
                <button type="submit" name="upload_gallery" class="btn-primary" style="height:45px; background:var(--primary); color:white; border:none; padding:0 25px; border-radius:8px; cursor:pointer; font-weight:600;">
                    Upload
                </button>
            </form>
        </div>

        <div class="gallery-grid">
            <?php while($row = mysqli_fetch_assoc($gallery)): ?>
            <div class="gallery-item">
                <img src="../assets/uploads/gallery/<?= $row['image']; ?>" class="gallery-img">
                <div class="gallery-info">
                    <p><?= $row['caption']; ?></p>
                    <div style="display: flex; gap: 10px;">
                        <a href="galeri_edit.php?id=<?= $row['id']; ?>" style="color: #3b82f6;"><i class="fas fa-edit"></i></a>
                        <a href="galeri.php?delete=<?= $row['id']; ?>" class="btn-delete-gal" onclick="return confirm('Hapus foto ini?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>