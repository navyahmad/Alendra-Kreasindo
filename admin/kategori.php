<?php
include 'auth_check.php';
include '../includes/db.php';

// --- LOGIKA TAMBAH KATEGORI ---
if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    // Membuat slug otomatis (contoh: "Palet Plastik" jadi "palet-plastik")
    $slug = strtolower(str_replace(' ', '-', $name));
    
    $query = "INSERT INTO categories (name, slug) VALUES ('$name', '$slug')";
    if(mysqli_query($conn, $query)) {
        header("Location: kategori.php?status=success");
        exit();
    }
}

// --- LOGIKA HAPUS KATEGORI ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id = '$id'");
    header("Location: kategori.php?status=deleted");
    exit();
}

// Ambil data terbaru
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        /* Tambahan CSS Responsif untuk Tabel */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .btn-delete {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }
        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }
        /* Penyesuaian form di mobile */
        @media (max-width: 576px) {
            .form-inline {
                flex-direction: column;
            }
            .form-inline button {
                width: 100%;
            }
        }

        .action-gap {
    display: flex;
    gap: 10px; /* Jarak antar tombol agar tidak menempel */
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
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">
        <div class="header-title">
            <h1>Kelola Kategori</h1>
            <p>Atur kategori produk agar katalog lebih rapi.</p>
        </div>

        <div class="card" style="margin-top: 30px;">
            <form action="" method="POST" class="form-inline" style="display: flex; gap: 10px;">
                <input type="text" name="name" placeholder="Nama Kategori Baru..." required 
                       style="padding: 10px; border-radius: 8px; border: 1px solid #ddd; flex: 1;">
                <button type="submit" name="add_category" class="btn-primary" 
                        style="background: var(--primary); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </form>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Kategori</th>
                            <th>Slug (URL)</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($row = mysqli_fetch_assoc($categories)): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td style="font-weight: 600;"><?= $row['name']; ?></td>
                            <td style="color: #64748b; font-size: 0.9rem;"><?= $row['slug']; ?></td>
                            <td>
                                <div class="action-gap">
                                    <a href="kategori_edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="kategori.php?delete=<?= $row['id']; ?>" class="btn-delete-text" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>