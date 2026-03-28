<?php
include 'auth_check.php';
include '../includes/db.php';

// Ambil kategori untuk dropdown select
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $slug = strtolower(str_replace(' ', '-', $name));

    // Logika Upload Gambar
    $filename = $_FILES['image']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed_ext = array('png', 'jpg', 'jpeg', 'webp');

    if (in_array($ext, $allowed_ext)) {
        $unique_name = uniqid() . '_' . time() . '.' . $ext; 
        $tmp_name = $_FILES['image']['tmp_name'];
        $destination = '../assets/uploads/' . $unique_name;

        if (move_uploaded_file($tmp_name, $destination)) {
            $query = "INSERT INTO products (category_id, name, slug, price, image, description) 
                      VALUES ('$category_id', '$name', '$slug', '$price', '$unique_name', '$description')";
            
            if (mysqli_query($conn, $query)) {
                header("Location: produk.php?status=success");
                exit();
            }
        }
    } else {
        $error = "Format file tidak didukung!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        .form-card { width: 100%; margin-top: 25px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #1e293b; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: inherit; box-sizing: border-box; font-size: 0.95rem; }
        .form-control:focus { outline: none; border-color: #22c55e; box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1); }
        textarea.form-control { height: 150px; resize: vertical; }
        
        .row-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-flex { display: flex; gap: 12px; margin-top: 10px; }
        .btn-save { background: #22c55e; color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: 600; flex: 2; transition: 0.3s; }
        .btn-save:hover { background: #16a34a; }
        .btn-cancel { background: white; color: #64748b; border: 1px solid #e2e8f0; padding: 12px 30px; border-radius: 8px; text-decoration: none; text-align: center; flex: 1; font-weight: 600; transition: 0.3s; }
        .btn-cancel:hover { background: #f8fafc; }

        @media (max-width: 768px) { .row-grid { grid-template-columns: 1fr; gap: 0; } .btn-flex { flex-direction: column; } }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="content">
        <div class="header-title">
            <h1>Tambah Produk Baru</h1>
            <p>Kelola inventaris CV Alendra dengan menambahkan produk berkualitas.</p>
        </div>

        <div class="card form-card">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama produk" required>
                </div>

                <div class="row-grid">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($c = mysqli_fetch_assoc($categories)): ?>
                                <option value="<?= $c['id']; ?>"><?= $c['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" placeholder="150000" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Foto Produk</label>
                    <input type="file" name="image" class="form-control" accept=".jpg, .jpeg, .png, .webp" required>
                    <small style="color: #94a3b8; display: block; margin-top: 5px;">Rekomendasi ukuran: 800x800px (Max 2MB).</small>
                </div>

                <div class="form-group">
                    <label>Deskripsi Produk</label>
                    <textarea name="description" class="form-control" placeholder="Tuliskan spesifikasi, ukuran, atau keunggulan produk..."></textarea>
                </div>

                <div class="btn-flex">
                    <button type="submit" name="add_product" class="btn-save">
                        <i class="fas fa-plus-circle"></i> Simpan Produk
                    </button>
                    <a href="produk.php" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>