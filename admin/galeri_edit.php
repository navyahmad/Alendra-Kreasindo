<?php
include 'auth_check.php';
include '../includes/db.php';

if (!isset($_GET['id'])) { header("Location: galeri.php"); exit(); }

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM gallery WHERE id = '$id'");
$data = mysqli_fetch_assoc($res);

if (!$data) { header("Location: galeri.php"); exit(); }

if (isset($_POST['update_gallery'])) {
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    $old_image = $_POST['old_image'];

    if ($_FILES['image']['name'] != "") {
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed_ext = array('png', 'jpg', 'jpeg', 'webp');

        if (!in_array($ext, $allowed_ext)) {
            $error = "Format file tidak didukung! Gunakan JPG, PNG, atau WebP.";
        } else {
            $unique_name = uniqid() . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/gallery/' . $unique_name)) {
                if (file_exists('../assets/uploads/gallery/' . $old_image)) {
                    unlink('../assets/uploads/gallery/' . $old_image);
                }
                $image_to_save = $unique_name;
            }
        }
    } else {
        $image_to_save = $old_image;
    }

    if (!isset($error)) {
        $query = "UPDATE gallery SET image = '$image_to_save', caption = '$caption' WHERE id = '$id'";
        if (mysqli_query($conn, $query)) {
            header("Location: galeri.php?status=updated");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Galeri | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        .form-full { width: 100%; margin-top: 25px; }
        .img-edit-preview {
            display: flex;
            align-items: center;
            gap: 25px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            border: 1px dashed #cbd5e1;
            margin-bottom: 20px;
        }
        .img-edit-preview img {
            width: 250px;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e293b; }
        .input-control { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-family: inherit; box-sizing: border-box; }
        .input-control:focus { outline: none; border-color: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1); }
        
        .btn-flex { display: flex; gap: 12px; margin-top: 25px; }
        .btn-save { background: #22c55e; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: 600; flex: 2; transition: 0.3s; }
        .btn-cancel { background: white; color: #64748b; border: 1px solid #e2e8f0; padding: 12px 30px; border-radius: 8px; text-decoration: none; text-align: center; flex: 1; font-weight: 600; transition: 0.3s; }

        @media (max-width: 768px) {
            .img-edit-preview { flex-direction: column; text-align: center; }
            .img-edit-preview img { width: 100%; }
            .btn-flex { flex-direction: column; }
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content">
        <div class="header-title">
            <h1>Edit Galeri</h1>
            <p>Perbarui dokumentasi kegiatan operasional Alendra.</p>
        </div>

        <div class="card form-full">
            <?php if(isset($error)): ?> <div style="color:red; margin-bottom:15px;"><?= $error; ?></div> <?php endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="old_image" value="<?= $data['image']; ?>">

                <div class="img-edit-preview">
                    <img src="../assets/uploads/gallery/<?= $data['image']; ?>" alt="Preview">
                    <div style="flex: 1;">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Ganti Foto Dokumentasi</label>
                        <input type="file" name="image" class="input-control" accept=".png, .jpg, .jpeg, .webp">
                        <small style="color: #64748b; display: block; margin-top: 5px;">Abaikan jika tidak ingin mengubah gambar.</small>
                    </div>
                </div>

                <div class="input-group">
                    <label>Keterangan Foto (Caption)</label>
                    <input type="text" name="caption" class="input-control" value="<?= $data['caption']; ?>" required>
                </div>

                <div class="btn-flex">
                    <button type="submit" name="update_gallery" class="btn-save">
                        <i class="fas fa-save" style="margin-right: 8px;"></i> Simpan Perubahan
                    </button>
                    <a href="galeri.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>