<?php
include 'auth_check.php';
include '../includes/db.php';

// --- LOGIKA HAPUS PRODUK ---
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    // 1. Ambil nama file gambar dari database
    $res = mysqli_query($conn, "SELECT image FROM products WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);
    
    if ($data) {
        // 2. Hapus file fisik di folder uploads
        $filepath = '../assets/uploads/' . $data['image'];
        if (file_exists($filepath)) {
            unlink($filepath);
        }
        
        // 3. Hapus data dari database
        mysqli_query($conn, "DELETE FROM products WHERE id = '$id'");
    }
    
    header("Location: produk.php?status=deleted");
    exit();
}

// Ambil data produk dengan JOIN ke kategori
$query = "SELECT p.*, c.name as cat_name 
          FROM products p 
          JOIN categories c ON p.category_id = c.id 
          ORDER BY p.id DESC";
$products = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        .table-responsive {
            overflow-x: auto;
            margin-top: 20px;
        }
        .img-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }
        .price-tag {
            font-weight: 700;
            color: var(--sidebar-bg);
        }
        .action-gap {
            display: flex;
            gap: 8px;
        }
        .btn-edit {
            color: #3b82f6;
            background: rgba(59, 130, 246, 0.1);
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .btn-delete-text {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .badge-cat {
            background: #f1f5f9;
            color: #475569;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .header-flex {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start !important;
            }
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">
        <div class="header-flex" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="header-title">
                <h1>Manajemen Produk</h1>
                <p>Total: <strong><?= mysqli_num_rows($products); ?></strong> produk terdaftar.</p>
            </div>
            <a href="produk_tambah.php" class="btn-primary" style="background: var(--primary); color: white; text-decoration: none; padding: 12px 20px; border-radius: 8px; font-weight: 600;">
                <i class="fas fa-plus"></i> Tambah Produk
            </a>
        </div>

        <div class="card" style="margin-top: 30px;">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="80">No</th>
                            <th width="80">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if(mysqli_num_rows($products) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($products)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <img src="../assets/uploads/<?= $row['image']; ?>" class="img-preview" alt="produk">
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-main);"><?= $row['name']; ?></div>
                                    <!-- <small style="color: #94a3b8;">ID: #<?= $row['id']; ?></small> -->
                                </td>
                                <td><span class="badge-cat"><?= $row['cat_name']; ?></span></td>
                                <td class="price-tag">Rp <?= number_format($row['price'], 0, ',', '.'); ?></td>
                                <td>
                                    <div class="action-gap">
                                        <a href="produk_edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="produk.php?delete=<?= $row['id']; ?>" class="btn-delete-text" onclick="return confirm('Hapus produk ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                                    <i class="fas fa-box-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                                    Belum ada produk yang ditambahkan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>