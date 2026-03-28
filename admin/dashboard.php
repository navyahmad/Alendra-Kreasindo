<?php
include 'auth_check.php';
include '../includes/db.php';

// Ambil data statistik
$res_produk = mysqli_query($conn, "SELECT id FROM products");
$total_produk = mysqli_num_rows($res_produk);

$res_kat = mysqli_query($conn, "SELECT id FROM categories");
$total_kat = mysqli_num_rows($res_kat);

$res_galeri = mysqli_query($conn, "SELECT id FROM gallery");
$total_galeri = mysqli_num_rows($res_galeri);

// Tambahan: Ambil 5 Produk Terbaru untuk ditampilkan di bawah card
$latest_products = mysqli_query($conn, "SELECT p.*, c.name as category_name 
                                        FROM products p 
                                        JOIN categories c ON p.category_id = c.id 
                                        ORDER BY p.id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | CV Alendra Kreasindo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <style>
        /* Styling tambahan untuk tabel ringkasan di dashboard */
        .dashboard-main {
            margin-top: 30px;
            width: 100%;
        }
        
        .recent-box {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            overflow: hidden;
            border: 1px solid #f1f5f9;
        }

        .recent-header {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .recent-header h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .btn-view-all {
            font-size: 0.85rem;
            color: #22c55e;
            text-decoration: none;
            font-weight: 600;
        }

        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-table th {
            text-align: left;
            background: #f8fafc;
            padding: 12px 20px;
            font-size: 0.85rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .recent-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
            color: #334155;
        }

        .recent-table tr:last-child td {
            border-bottom: none;
        }

        .img-thumb {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 6px;
        }

        .badge-cat {
            background: #f0fdf4;
            color: #16a34a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .recent-table th:nth-child(3), 
            .recent-table td:nth-child(3) { display: none; } /* Sembunyikan kategori di mobile agar tidak sesak */
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">
        <div class="header-title">
            <h1>Halo, Admin <?= $_SESSION['username']; ?></h1>
            <p>Berikut adalah ringkasan data operasional CV Alendra Kreasindo hari ini.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $total_produk; ?></h3>
                    <span>Total Produk</span>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $total_galeri; ?></h3>
                    <span>Foto Galeri</span>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-camera-retro"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= $total_kat; ?></h3>
                    <span>Kategori</span>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-folder-open"></i>
                </div>
            </div>

            <!-- <div class="stat-card">
                <div class="stat-info">
                    <h3 style="color: #22c55e;">Online</h3>
                    <span>Status Server</span>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-server"></i>
                </div>
            </div> -->
        </div>

        <div class="dashboard-main">
            <div class="recent-box">
                <div class="recent-header">
                    <h2>Produk Terbaru yang Ditambahkan</h2>
                    <a href="produk.php" class="btn-view-all">Lihat Semua Produk <i class="fas fa-arrow-right"></i></a>
                </div>
                <div style="overflow-x: auto;">
                    <table class="recent-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($latest_products) > 0): ?>
                                <?php while($p = mysqli_fetch_assoc($latest_products)): ?>
                                <tr>
                                    <td>
                                        <img src="../assets/uploads/<?= $p['image']; ?>" 
                                        class="img-thumb" 
                                        alt="<?= $p['name']; ?>" 
                                        loading="lazy">
                                    </td>
                                    <td><strong><?= $p['name']; ?></strong></td>
                                    <td><span class="badge-cat"><?= $p['category_name']; ?></span></td>
                                    <td>Rp <?= number_format($p['price'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: #94a3b8; padding: 30px;">Belum ada data produk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


<script>
    // Efek sederhana: Memberi feedback saat tombol ditekan
    document.querySelectorAll('button, .btn-save, .btn-cancel').forEach(button => {
        button.addEventListener('mousedown', function() {
            this.style.transform = "scale(0.98)";
        });
        button.addEventListener('mouseup', function() {
            this.style.transform = "scale(1)";
        });
    });

    // Menghilangkan pesan sukses otomatis setelah 3 detik
    const alerts = document.querySelectorAll('.alert-success, .alert-error');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });
</script>

</body>
</html>