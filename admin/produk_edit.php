<?php
include 'auth_check.php';
include '../includes/db.php';

if(!isset($_GET['id'])) { header("Location: produk.php"); exit(); }

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res_prod = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$p = mysqli_fetch_assoc($res_prod);

if(!$p) { header("Location: produk.php"); exit(); }

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $old_image = $_POST['old_image'];
    $slug = strtolower(str_replace(' ', '-', $name));

    if ($_FILES['image']['name'] != "") {
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $allowed_ext = array('png', 'jpg', 'jpeg', 'webp');

        if(in_array($ext, $allowed_ext)) {
            $new_name = uniqid() . '_' . time() . '.' . $ext;
            if(move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/' . $new_name)) {
                if (file_exists('../assets/uploads/' . $old_image)) { unlink('../assets/uploads/' . $old_image); }
                $image_to_save = $new_name;
            }
        }
    } else {
        $image_to_save = $old_image;
    }

    $update = "UPDATE products SET category_id='$category_id', name='$name', slug='$slug', price='$price', image='$image_to_save', description='$description' WHERE id='$id'";

    if (mysqli_query($conn, $update)) {
        header("Location: produk.php?status=updated");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        .form-card { width: 100%; margin-top: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e293b; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: inherit; box-sizing: border-box; }
        .form-control:focus { outline: none; border-color: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1); }
        
        .img-preview-box { display: flex; align-items: center; gap: 20px; background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px dashed #cbd5e1; margin-bottom: 15px; }
        .current-img { width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 2px solid white; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        
        .row-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-flex { display: flex; gap: 12px; margin-top: 10px; }
        .btn-save { background: #22c55e; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: 600; flex: 2; transition: 0.3s; }
        .btn-cancel { background: white; color: #64748b; border: 1px solid #e2e8f0; padding: 12px 30px; border-radius: 8px; text-decoration: none; text-align: center; flex: 1; font-weight: 600; transition: 0.3s; }

        @media (max-width: 768px) { .row-grid { grid-template-columns: 1fr; } .btn-flex { flex-direction: column; } .img-preview-box { flex-direction: column; text-align: center; } }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="content">
        <div class="header-title">
            <h1>Edit Produk</h1>
            <p>Memperbarui informasi: <span style="color: #22c55e; font-weight: 700;"><?= $p['name']; ?></span></p>
        </div>

        <div class="card form-card">
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="old_image" value="<?= $p['image']; ?>">

                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-control" value="<?= $p['name']; ?>" required>
                </div>

                <div class="row-grid">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" class="form-control" required>
                            <?php while($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?= $c['id']; ?>" <?= ($c['id'] == $p['category_id']) ? 'selected' : ''; ?>>
                                    <?= $c['name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" value="<?= $p['price']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Foto Produk</label>
                    <div class="img-preview-box">
                        <img src="../assets/uploads/<?= $p['image']; ?>" class="current-img">
                        <div style="flex: 1;">
                            <input type="file" name="image" class="form-control" accept=".jpg, .jpeg, .png, .webp">
                            <!-- <small style="color: #64748b; display:block; margin-top:5px;">Biarkan kosong jika tidak ingin mengganti gambar.</small> -->
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi Produk</label>
                    <textarea name="description" class="form-control" style="height:150px;"><?= $p['description']; ?></textarea>
                </div>

                <div class="btn-flex">
                    <button type="submit" name="update_product" class="btn-save">Update Perubahan</button>
                    <a href="produk.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>