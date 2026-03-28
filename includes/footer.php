<footer style="background: #0a0f1c; color: #f8fafc; padding: 80px 5% 30px; margin-top: 100px;">
    <div style="max-width: 1300px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 50px;">
        
        <div>
            <img src="assets/img/logo_alendra.jpg" alt="Logo" style="height: 40px; filter: brightness(0) invert(1); margin-bottom: 20px;">
            <h3 style="font-size: 1.2rem; margin-bottom: 15px; color: var(--light);">CV Alendra Kreasindo</h3>
            <p style="color: #94a3b8; font-size: 0.95rem; line-height: 1.8;">
                Inovasi pallet plastik berkualitas tinggi untuk solusi logistik internasional yang berkelanjutan dan ramah lingkungan.
            </p>
        </div>

        <div>
            <h4 style="color: var(--light); margin-bottom: 25px; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Navigasi</h4>
            <ul style="list-style: none;">
                <li style="margin-bottom: 12px;"><a href="index.php" style="color: #94a3b8; text-decoration: none; transition: 0.3s;">Beranda</a></li>
                <li style="margin-bottom: 12px;"><a href="katalog.php" style="color: #94a3b8; text-decoration: none; transition: 0.3s;">Katalog Produk</a></li>
                <li style="margin-bottom: 12px;"><a href="admin/login.php" style="color: #94a3b8; text-decoration: none; transition: 0.3s;">Admin Panel</a></li>
            </ul>
        </div>

        <div>
            <h4 style="color: var(--light); margin-bottom: 25px; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Kontak Kami</h4>
            <p style="color: #94a3b8; margin-bottom: 15px; font-size: 0.95rem;">
                <i class="fas fa-map-marker-alt" style="color: var(--primary); margin-right: 10px;"></i> Jawa Timur, Indonesia
            </p>
            <p style="color: #94a3b8; margin-bottom: 15px; font-size: 0.95rem;">
                <i class="fas fa-envelope" style="color: var(--primary); margin-right: 10px;"></i> marketing@alendrakreasindo.com
            </p>
            <p style="color: #94a3b8; font-size: 0.95rem;">
                <i class="fab fa-whatsapp" style="color: var(--primary); margin-right: 10px;"></i> +62 812 3456 7890
            </p>
        </div>
    </div>

    <div style="max-width: 1300px; margin: 60px auto 0; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <p style="color: #64748b; font-size: 0.85rem;">
            &copy; <?= date('Y'); ?> CV Alendra Kreasindo. All Rights Reserved.
        </p>
        <div style="display: flex; gap: 20px;">
            <a href="#" style="color: #64748b; font-size: 1.1rem;"><i class="fab fa-linkedin"></i></a>
            <a href="#" style="color: #64748b; font-size: 1.1rem;"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
</footer>

<script>
    // Script Hamburger Menu
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');

    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
        const icon = hamburger.querySelector('i');
        icon.classList.toggle('fa-bars');
        icon.classList.toggle('fa-times');
    });

    // Menutup menu saat link diklik (untuk mobile)
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
        });
    });
</script>

<script src="../assets/js/script.js"></script>

</body>
</html>