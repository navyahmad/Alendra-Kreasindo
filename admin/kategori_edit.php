<?php
include 'auth_check.php';
include '../includes/db.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: kategori.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM categories WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    header("Location: kategori.php");
    exit();
}

// Proses Update
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $slug = strtolower(str_replace(' ', '-', $name));

    $update = mysqli_query($conn, "UPDATE categories SET name = '$name', slug = '$slug' WHERE id = '$id'");

    if ($update) {
        header("Location: kategori.php?status=updated");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | Admin Alendra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        /* Perubahan agar card penuh dan rapi */
        .form-container {
            margin-top: 30px;
            width: 100%; /* Memenuhi lebar konten */
        }
        
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #1e293b;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
        }

        .btn-flex {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-save {
            background: #22c55e;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-save:hover {
            background: #16a34a;
        }

        .btn-back {
            background: white;
            color: #64748b;
            border: 1px solid #e2e8f0;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            text-align: center;
        }

        .btn-back:hover {
            background: #f8fafc;
            color: #1e293b;
        }

        /* Responsif untuk layar HP */
        @media (max-width: 600px) {
            .btn-flex {
                flex-direction: column;
            }
            .btn-save, .btn-back {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">
        <div class="header-title">
            <h1>Edit Kategori</h1>
            <p>Memperbarui informasi kategori: <span style="color: #22c55e; font-weight: 700;"><?= $data['name']; ?></span></p>
        </div>

        <div class="card form-container">
            <form action="" method="POST">
                <div class="form-group">
                    <label for="name">Nama Kategori</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?= $data['name']; ?>" required autocomplete="off">
                </div>

                <div class="btn-flex">
                    <button type="submit" name="update" class="btn-save">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="kategori.php" class="btn-back">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>