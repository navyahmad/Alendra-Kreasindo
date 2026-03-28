<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// Ambil kategori untuk filter
$categories = mysqli_query($conn, "SELECT * FROM categories");

// Logika Filter
$cat_id = isset($_GET['category']) ? $_GET['category'] : '';
$query = "SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id";
if($cat_id) {
    $query .= " WHERE p.category_id = '$cat_id'";
}
$products = mysqli_query($conn, $query);
?>

<section class="catalog-header">
    <div class="container-custom">
        <div class="header-content reveal-up">
            <span class="sub-label">OUR SOLUTIONS</span>
            <h1 class="display-large">Katalog Produk</h1>
            <p class="lead-text">Solusi palet plastik berkualitas tinggi dengan rekayasa polimer presisi untuk efisiensi logistik masa depan.</p>
        </div>
    </div>
</section>

<section class="catalog-main">
    <div class="container-custom">
        <div class="filter-container reveal-up">
            <div class="filter-tabs">
                <a href="katalog.php" class="tab-item <?= $cat_id == '' ? 'active' : '' ?>">Semua Produk</a>
                <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                    <a href="katalog.php?category=<?= $cat['id'] ?>" 
                       class="tab-item <?= $cat_id == $cat['id'] ? 'active' : '' ?>">
                       <?= $cat['name'] ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="product-grid">
            <?php if(mysqli_num_rows($products) > 0): ?>
                <?php $delay = 0.1; ?>
                <?php while($row = mysqli_fetch_assoc($products)): ?>
                <div class="modern-product-card reveal-up" style="transition-delay: <?= $delay; ?>s">
                    <div class="card-inner">
                        <div class="image-wrapper">
                            <img src="assets/uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
                            <!-- <div class="image-overlay">
                                <span class="view-detail">Lihat Detail</span>
                            </div> -->
                        </div>
                        <div class="content-wrapper">
                            <span class="product-category"><?= $row['cat_name'] ?></span>
                            <h3 class="product-title"><?= $row['name'] ?></h3>
                            <p class="product-desc"><?= substr($row['description'], 0, 90) ?>...</p>
                            <div class="card-footer">
                                <div class="price-tag">
                                    <small>Mulai dari</small>
                                    <span class="price-val">Rp <?= number_format($row['price'], 0, ',', '.') ?></span>
                                </div>
                                <a href="https://wa.me/628123456789?text=Halo+Alendra+Kreasindo,+saya+melihat+katalog+di+website+dan+tertarik+untuk+mengetahui+informasi+lebih+lanjut+mengenai+produk+*<?= urlencode($row['name']) ?>*+dari+kategori+*<?= urlencode($row['cat_name']) ?>*.+Mohon+info+detail+spesifikasi+dan+minimal+pemesanannya.+Terima+kasih." 
                                    target="_blank" class="btn-buy-pill">
                                    <i class="fab fa-whatsapp"></i> Beli
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $delay += 0.1; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <p>Belum ada produk untuk kategori ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>