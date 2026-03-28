<?php 
include 'includes/db.php';
include 'includes/header.php'; 
$gallery = mysqli_query($conn, "SELECT * FROM gallery ORDER BY created_at DESC");
?>

<section class="page-header">
    <div class="container">
        <h1>Galeri Alendra</h1>
        <p>Dokumentasi aktivitas dan proyek pengelolaan sampah plastik kami.</p>
    </div>
</section>

<section class="gallery-section">
    <div class="container">
        <div class="masonry-grid">
            <?php while($img = mysqli_fetch_assoc($gallery)): ?>
            <div class="masonry-item">
                <img src="assets/uploads/<?= $img['image'] ?>" alt="<?= $img['caption'] ?>">
                <div class="masonry-overlay">
                    <span><?= $img['caption'] ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>