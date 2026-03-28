<?php 
include 'includes/db.php';
include 'includes/header.php'; 

// Ambil data galeri untuk section dokumentasi
$query_galeri = mysqli_query($conn, "SELECT * FROM gallery ORDER BY id DESC LIMIT 6");
?>

<div id="google_translate_element" style="display:none;"></div>

<main class="main-site">
    <section class="hero-center">
        <div class="container">
            <div class="hero-wrapper">
                <div class="reveal-fade">
                    <span class="badge-modern">
                        <i class="fas fa-leaf"></i> Innovation for Earth
                    </span>
                </div>

                <h1 class="display-huge reveal-up">
                    Engineering a <br>
                    <span class="green-gradient-text">Circular Economy</span>
                </h1>

                <p class="hero-subtitle reveal-up-delayed">
                    Sejak 2019, CV Alendra Kreasindo hadir sebagai pionir transformasi limbah plastik 
                    menjadi solusi infrastruktur logistik premium dengan standar internasional.
                </p>

                <div class="hero-cta reveal-up-more">
                    <a href="katalog.php" class="btn-glow">
                        <span>Lihat Katalog Produk</span>
                    </a>
                    <!-- <a href="#science" class="btn-text-icon">
                        Our Science <i class="fas fa-chevron-right"></i>
                    </a> -->
                </div>
            </div>
        </div>

        <div class="bg-blur-ornament"></div>
    </section>

    <section class="visi-misi-section">
    <div class="container">
        <div class="section-header reveal-up">
            <span class="label-tiny">Purpose & Direction</span>
            <h2 class="display-medium">Komitmen Kami Untuk Masa Depan</h2>
        </div>

        <div class="vm-grid">
            <div class="vm-card reveal-left">
                <div class="vm-icon-wrapper">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="vm-content">
                    <h4>Visi</h4>
                    <p>Menjadi distributor utama Plastic Pallet yang memberikan solusi untuk kebutuhan setiap customer dengan kualitas dan service after sales terbaik.</p>
                </div>
            </div>

            <div class="vm-card reveal-right">
                <div class="vm-icon-wrapper">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="vm-content">
                    <h4>Misi</h4>
                     <p>Menjangkau seluruh customer diseluruh Indonesia dan luar negeri dengan sebagai pilihan utama untuk setiap kebutuhan pallet plastik.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- teknologi -->
<section id="science" class="science-section">
    <div class="container-custom">
        <div class="sci-header reveal-up">
            <span class="sci-badge">Innovation & Technology</span>
            <h2 class="sci-title">Inovasi Material & Teknologi</h2>
            <div class="sci-line"></div>
            <p class="sci-desc">Kami menggabungkan rekayasa polimer dengan proses manufaktur presisi untuk menciptakan produk yang melampaui standar industri global.</p>
        </div>

        <div class="science-grid">
            <div class="science-card reveal-up">
                <div class="sci-icon-box">
                    <i class="fas fa-microscope"></i>
                </div>
                <h4>High-Grade Re-Polymer</h4>
                <p>Proses pemurnian molekul plastik pasca-konsumsi untuk mengembalikan kekuatan mekanis material setara plastik murni.</p>
                <span class="sci-num-bg">01</span>
            </div>

            <div class="science-card reveal-up" style="transition-delay: 0.2s;">
                <div class="sci-icon-box">
                    <i class="fas fa-vial"></i>
                </div>
                <h4>Multi-Layer Processing</h4>
                <p>Teknologi khusus untuk mengolah limbah plastik multilayer (MLP) yang sulit didaur ulang menjadi struktur palet yang solid.</p>
                <span class="sci-num-bg">02</span>
            </div>

            <div class="science-card reveal-up" style="transition-delay: 0.4s;">
                <div class="sci-icon-box">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Impact Durability Tech</h4>
                <p>Formulasi aditif khusus yang meningkatkan ketahanan terhadap benturan ekstrem dan suhu cuaca yang fluktuatif.</p>
                <span class="sci-num-bg">03</span>
            </div>
        </div>
    </div>
</section>

<!-- perjalanan -->
 <section id="milestone" class="milestone-section">
    <div class="container-custom">
        <div class="section-header reveal-up">
            <span class="label-light">Our Journey</span>
            <h2 class="display-medium text-white">Jejak Langkah Alendra</h2>
            <p class="section-subtitle text-light-gray">Transformasi dari ide sederhana menjadi pemimpin inovasi palet plastik berkelanjutan di Indonesia.</p>
        </div>

        <div class="timeline-container">
            <div class="timeline-line"></div>

            <div class="timeline-item reveal-left">
                <div class="timeline-dot"></div>
                <div class="timeline-date">2019</div>
                <div class="timeline-content">
                    <h4>The Beginning</h4>
                    <p>CV Alendra Kreasindo resmi didirikan dengan fokus pada distribusi palet plastik berkualitas untuk industri lokal.</p>
                </div>
            </div>

            <div class="timeline-item reveal-right">
                <div class="timeline-dot"></div>
                <div class="timeline-date">2021</div>
                <div class="timeline-content">
                    <h4>R&D Innovation</h4>
                    <p>Mulai mengembangkan riset pengolahan limbah plastik multilayer (MLP) untuk menciptakan bahan baku palet yang lebih ramah lingkungan.</p>
                </div>
            </div>

            <div class="timeline-item reveal-left">
                <div class="timeline-dot"></div>
                <div class="timeline-date">2023</div>
                <div class="timeline-content">
                    <h4>Market Expansion</h4>
                    <p>Berhasil menjangkau lebih dari 500+ perusahaan di seluruh Indonesia dan mulai melakukan ekspor perdana ke Asia Tenggara.</p>
                </div>
            </div>

            <div class="timeline-item reveal-right">
                <div class="timeline-dot"></div>
                <div class="timeline-date">2025</div>
                <div class="timeline-content">
                    <h4>Circular Economy Leader</h4>
                    <p>Menjadi pionir dalam implementasi ekonomi sirkular penuh dengan sistem buy-back palet plastik bekas untuk didaur ulang kembali.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!--proses daur ulang -->
<section id="recycling" class="recycling-section">
    <div class="container-custom">
        <div class="section-header reveal-up">
            <span class="label-tiny-center">Sustainability in Action</span>
            <h2 class="display-medium">Proses Daur Ulang MLP</h2>
            <p class="section-subtitle">Bagaimana kami mengubah limbah plastik multilayer menjadi infrastruktur logistik yang bernilai tinggi.</p>
        </div>

        <div class="process-flow-container">
            <div class="process-item reveal-up">
                <div class="process-icon-wrapper">
                    <i class="fas fa-truck-loading"></i>
                    <div class="step-number">1</div>
                </div>
                <div class="process-text">
                    <h4>Pengumpulan</h4>
                    <p>Limbah MLP dikumpulkan dari bank sampah & aggregator mitra.</p>
                </div>
                <div class="process-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <div class="process-item reveal-up" style="transition-delay: 0.2s;">
                <div class="process-icon-wrapper">
                    <i class="fas fa-sync-alt"></i>
                    <div class="step-number">2</div>
                </div>
                <div class="process-text">
                    <h4>Sortir & Giling</h4>
                    <p>Pemisahan jenis plastik dan proses pencucian serta pencacahan.</p>
                </div>
                <div class="process-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <div class="process-item reveal-up" style="transition-delay: 0.4s;">
                <div class="process-icon-wrapper">
                    <i class="fas fa-fire-alt"></i>
                    <div class="step-number">3</div>
                </div>
                <div class="process-text">
                    <h4>Peletisasi</h4>
                    <p>Cacahan bersih diproses menjadi biji plastik daur ulang berkualitas.</p>
                </div>
                <div class="process-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <div class="process-item reveal-up" style="transition-delay: 0.6s;">
                <div class="process-icon-wrapper">
                    <i class="fas fa-box-open"></i>
                    <div class="step-number">4</div>
                </div>
                <div class="process-text">
                    <h4>Produk Akhir</h4>
                    <p>Injeksi material menjadi Palet Industri dan produk lainnya.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- dokumentasi -->
 <section id="gallery" class="gallery-section">
    <div class="container-custom">
        <div class="section-header reveal-up">
            <span class="label-tiny-center">Inside Alendra</span>
            <h2 class="display-medium">Dokumentasi Operasional</h2>
            <p class="section-subtitle">Intip lebih dekat dedikasi tim kami dalam menjaga standar kualitas dan keberlanjutan di setiap proses produksi.</p>
        </div>

        <div class="gallery-stack-grid">
            <div class="gallery-item item-large reveal-up">
                <img src="assets/img/doc-1.jpg" alt="Produksi Palet">
                <div class="gallery-overlay">
                    <span>Proses Injeksi Presisi</span>
                </div>
            </div>

            <div class="gallery-item item-medium reveal-up" style="transition-delay: 0.1s;">
                <img src="assets/img/doc-2.jpg" alt="Tim Quality Control">
                <div class="gallery-overlay">
                    <span>Quality Control</span>
                </div>
            </div>

            <div class="gallery-item item-medium reveal-up" style="transition-delay: 0.2s;">
                <img src="assets/img/doc-3.jpg" alt="Gudang Logistik">
                <div class="gallery-overlay">
                    <span>Manajemen Logistik</span>
                </div>
            </div>

            <div class="gallery-item item-small reveal-up" style="transition-delay: 0.3s;">
                <img src="assets/img/doc-4.jpg" alt="Kunjungan Mitra">
                <div class="gallery-overlay">
                    <span>Kolaborasi Strategis</span>
                </div>
            </div>

            <div class="gallery-item item-small reveal-up" style="transition-delay: 0.4s;">
                <img src="assets/img/doc-5.jpg" alt="Tim Alendra">
                <div class="gallery-overlay">
                    <span>Tim Professional</span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- tim -->
 <section id="leadership" class="leadership-section">
    <div class="container-custom">
        <div class="leadership-wrapper">
            <div class="leadership-info reveal-left">
                <h2 class="display-medium">Meet Our Leadership Team</h2>
                <p>Alendra Kreasindo dipimpin oleh tim inovator berpengalaman yang berdedikasi untuk memajukan teknologi daur ulang plastik guna mendukung ekonomi sirkular yang berkelanjutan.</p>
                
                <a href="#" class="btn-outline-green">
                    Get to know us <span class="arrow-circle">↗</span>
                </a>
            </div>

            <div class="team-grid">
                <div class="team-card reveal-up" style="transition-delay: 0.1s;">
                    <div class="team-photo">
                        <img src="assets/img/team-1.jpg" alt="Johan Kers">
                    </div>
                    <div class="team-detail">
                        <h4>Johan Kers, PhD</h4>
                        <span>Co-Founder & CEO</span>
                        <a href="#" class="linkedin-link"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="team-card reveal-up" style="transition-delay: 0.2s;">
                    <div class="team-photo">
                        <img src="assets/img/team-2.jpg" alt="Emily Duncan">
                    </div>
                    <div class="team-detail">
                        <h4>Emily Duncan, PhD</h4>
                        <span>Co-Founder & COO</span>
                        <a href="#" class="linkedin-link"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="team-card reveal-up" style="transition-delay: 0.3s;">
                    <div class="team-photo">
                        <img src="assets/img/team-3.jpg" alt="Miles Gander">
                    </div>
                    <div class="team-detail">
                        <h4>Miles Gander, PhD</h4>
                        <span>CTO</span>
                        <a href="#" class="linkedin-link"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- cta -->
 <section id="contact-cta" class="cta-section">
    <div class="container"> <div class="cta-wrapper reveal-up">
            <div class="cta-card-content">
                <h2 class="cta-heading">Mari kita bangun masa depan yang lebih baik bersama-sama.</h2>
                <p class="cta-description">Kami percaya bahwa kolaborasi dan komunitas adalah kunci untuk mendorong inovasi yang bermakna. Kami bermitra dengan bisnis, lembaga pemerintah, dan universitas untuk mempercepat inovasi dan komersialisasi teknologi daur ulang.</p>
                
                <div class="cta-action-area">
                    <a href="https://wa.me/628123456789" class="btn-pill-green">Hubungi kami</a>
                </div>
            </div>
            
            <div class="cta-visual-pattern">
                <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                    <path fill="rgba(26, 93, 26, 0.05)" d="M47,-62.1C59.1,-53.8,66.1,-38.3,71.2,-22.4C76.3,-6.5,79.5,9.8,75,24.1C70.5,38.4,58.3,50.7,44.4,59.3C30.5,67.8,15.3,72.6,0.1,72.5C-15,72.3,-30,67.3,-43.3,58.5C-56.5,49.7,-68.1,37.2,-73.4,22.4C-78.7,7.7,-77.7,-9.3,-71.4,-24.1C-65.1,-38.8,-53.4,-51.3,-39.9,-59.1C-26.4,-66.9,-13.2,-70,1.9,-72.6C16.9,-75.2,34.8,-70.4,47,-62.1Z" transform="translate(100 100)" />
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- partners -->
 <section id="partners-section" class="partners-area">
    <div class="partners-container">
        <div class="partners-header reveal-up">
            <h5 class="partners-label">OUR PARTNERS</h5>
        </div>
        
        <div class="partners-grid reveal-up">
            <div class="partner-item">
                <img src="assets/img/partner-ycomb.png" alt="Y Combinator">
            </div>
            <div class="partner-item">
                <img src="assets/img/partner-energy.png" alt="U.S. Department of Energy">
            </div>
            <div class="partner-item">
                <img src="assets/img/partner-nsf.png" alt="National Science Foundation">
            </div>
            <div class="partner-item">
                <img src="assets/img/partner-tcf.png" alt="Technology Commercialization Fund">
            </div>
            <div class="partner-item">
                <img src="assets/img/partner-darpa.png" alt="DARPA">
            </div>
            <div class="partner-item">
                <img src="assets/img/partner-agile.png" alt="Agile BioFoundry">
            </div>
            <div class="partner-item">
                <img src="assets/img/partner-oregon.png" alt="Business Oregon">
            </div>
            <div class="partner-item">
                <img src="assets/img/partner-onami.png" alt="ONAMI">
            </div>
        </div>
    </div>
</section>
</main>



<script type="text/javascript">
    // Fungsi untuk mendeteksi scroll dan memunculkan elemen
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal-left, .reveal-right, .reveal-up').forEach((el) => {
    observer.observe(el);
});
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<?php include 'includes/footer.php'; ?>