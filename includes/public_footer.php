<?php
// includes/public_footer.php
$stmtProfil = $pdo->query("SELECT * FROM profil_desa LIMIT 1");
$footerProfil = $stmtProfil->fetch();
$noTelepon = $footerProfil['no_telepon'] ?? '0857-6491-5036';
$emailDesa = $footerProfil['email'] ?? 'pelayanan@kampungjawa.desa.id';
$alamatDesa = $footerProfil['alamat'] ?? 'Jl. Lintas Barat Sumatera No. 45, Pekon Kampung Jawa, Kec. Pesisir Tengah, Kab. Pesisir Barat, Lampung, Kode Pos 34874';
?>
<style>
/* Guaranteed high-specificity Footer Styles matching screenshot 100% */
footer.footer-custom,
.footer-custom,
.footer-main {
    background: #154528 !important;
    background-color: #154528 !important;
    color: #ffffff !important;
    border-top: none !important;
    position: relative !important;
}

.footer-custom h4,
.footer-custom h5 {
    color: #ffffff !important;
    font-family: 'Outfit', sans-serif !important;
    font-weight: 700 !important;
}

.footer-custom p {
    color: #ffffff !important;
    opacity: 0.95 !important;
}

.footer-quick-links li a {
    color: #ffffff !important;
    font-size: 0.92rem !important;
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
}

.footer-quick-links li a .link-text {
    text-decoration: underline !important;
    text-underline-offset: 3px !important;
    color: #ffffff !important;
}

.footer-quick-links li a:hover,
.footer-quick-links li a:hover .link-text {
    color: #facc15 !important;
}

.footer-service-links li a.link-text {
    color: #ffffff !important;
    font-size: 0.92rem !important;
    text-decoration: underline !important;
    text-underline-offset: 3px !important;
}

.footer-service-links li a.link-text:hover {
    color: #facc15 !important;
}

.footer-contact-rows li i {
    color: #facc15 !important;
}

.footer-contact-rows li a {
    color: #ffffff !important;
    text-decoration: none !important;
}

.footer-contact-rows li a:hover {
    color: #facc15 !important;
    text-decoration: underline !important;
}

.social-circle-btn {
    width: 34px !important;
    height: 34px !important;
    border-radius: 50% !important;
    background: transparent !important;
    border: 1.5px solid #ffffff !important;
    color: #ffffff !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 0.95rem !important;
    text-decoration: none !important;
}

.social-circle-btn:hover {
    background: #facc15 !important;
    border-color: #facc15 !important;
    color: #154528 !important;
}

.footer-bottom-custom {
    background: rgba(0, 0, 0, 0.2) !important;
    color: #ffffff !important;
}
</style>

<footer class="footer-custom mt-auto" style="background: #154528 !important; background-color: #154528 !important; color: #ffffff !important;">
    <div class="container py-5">
        <div class="row g-4 justify-content-between">
            
            <!-- KOLOM 1: PROFIL DESA -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="assets/images/logo_desa.png" alt="Logo Desa Kampung Jawa" width="46" height="54" style="height: 50px; width: auto; max-width: 50px; object-fit: contain; background: rgba(255,255,255,0.1); padding: 3px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2);">
                    <div>
                        <h4 class="mb-0 text-white font-heading fw-bold" style="font-size: 1.35rem; line-height: 1.15;">Desa Kampung Jawa</h4>
                        <small class="text-warning fw-semibold d-block mt-1" style="font-size: 0.75rem; line-height: 1.2; color: #facc15 !important;">Kec. Pesisir Tengah, Kab. Pesisir Barat, Provinsi Lampung</small>
                    </div>
                </div>
                
                <p class="text-white mb-4" style="font-size: 0.88rem; line-height: 1.65; color: #ffffff !important; opacity: 0.95;">
                    Desa Kampung Jawa (Pekon Kampung Jawa) merupakan salah satu pekon yang terletak di jantung Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat, Provinsi Lampung. Dikenal dengan keramahan warga, panorama pesisir pantai yang indah, serta semangat gotong royong.
                </p>
                
                <div class="footer-social-icons d-flex gap-2">
                    <a href="#" class="social-circle-btn" title="Facebook" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-circle-btn" title="Instagram" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-circle-btn" title="YouTube" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $noTelepon) ?>" target="_blank" class="social-circle-btn" title="WhatsApp" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            
            <!-- KOLOM 2: TAUTAN CEPAT -->
            <div class="col-lg-2 col-md-6 ps-lg-4">
                <h5 class="text-white fw-bold mb-3 font-heading" style="font-size: 1.2rem;">Tautan Cepat</h5>
                <ul class="list-unstyled mb-0 footer-quick-links">
                    <li class="mb-2"><a href="index.php"><span style="color: #facc15; font-weight: bold; margin-right: 8px;">&gt;</span> <span class="link-text">Beranda</span></a></li>
                    <li class="mb-2"><a href="profil_desa.php"><span style="color: #facc15; font-weight: bold; margin-right: 8px;">&gt;</span> <span class="link-text">Profil Desa</span></a></li>
                    <li class="mb-2"><a href="layanan.php"><span style="color: #facc15; font-weight: bold; margin-right: 8px;">&gt;</span> <span class="link-text">Layanan Surat</span></a></li>
                    <li class="mb-2"><a href="berita.php"><span style="color: #facc15; font-weight: bold; margin-right: 8px;">&gt;</span> <span class="link-text">Berita Desa</span></a></li>
                    <li class="mb-2"><a href="pengumuman.php"><span style="color: #facc15; font-weight: bold; margin-right: 8px;">&gt;</span> <span class="link-text">Pengumuman</span></a></li>
                    <li class="mb-2"><a href="galeri.php"><span style="color: #facc15; font-weight: bold; margin-right: 8px;">&gt;</span> <span class="link-text">Galeri Foto</span></a></li>
                </ul>
            </div>
            
            <!-- KOLOM 3: LAYANAN SURAT & JAM PELAYANAN -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white fw-bold mb-3 font-heading" style="font-size: 1.2rem;">Layanan Surat</h5>
                <ul class="list-unstyled mb-4 footer-service-links">
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text fs-5" style="color: #facc15;"></i>
                        <a href="layanan.php#SKD" class="link-text">Surat Keterangan Domisili</a>
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text fs-5" style="color: #facc15;"></i>
                        <a href="layanan.php#SPK" class="link-text">Pengantar KTP / KK</a>
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text fs-5" style="color: #facc15;"></i>
                        <a href="layanan.php#SKU" class="link-text">Surat Keterangan Usaha</a>
                    </li>
                    <li class="mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark-text fs-5" style="color: #facc15;"></i>
                        <a href="layanan.php#SKTM" class="link-text">Surat Ket. Tidak Mampu</a>
                    </li>
                </ul>
                
                <div class="mt-3">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-clock fs-5" style="color: #facc15;"></i>
                        <span class="fw-bold" style="font-size: 0.95rem; color: #facc15;">Jam Pelayanan Kantor:</span>
                    </div>
                    <div class="ps-4 text-white" style="font-size: 0.85rem; line-height: 1.5; color: #ffffff !important;">
                        <div>Senin - Kamis : 08.00 - 15.00 WIB</div>
                        <div>Jumat : 08.00 - 11.30 WIB</div>
                    </div>
                </div>
            </div>
            
            <!-- KOLOM 4: KONTAK PELAYANAN -->
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white fw-bold mb-3 font-heading" style="font-size: 1.2rem;">Kontak Pelayanan</h5>
                <ul class="list-unstyled mb-0 footer-contact-rows">
                    
                    <!-- Alamat -->
                    <li class="d-flex align-items-start gap-3 mb-3">
                        <i class="bi bi-geo-alt-fill fs-5 mt-1 flex-shrink-0" style="color: #facc15;"></i>
                        <div class="text-white" style="font-size: 0.88rem; line-height: 1.5; color: #ffffff !important;">
                            Jl. Lintas Barat Sumatera No. 45, Pekon Kampung Jawa, Kec. Pesisir Tengah, Kab. Pesisir Barat, Lampung, Kode Pos 34874
                        </div>
                    </li>
                    
                    <!-- Telepon / WhatsApp -->
                    <li class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-telephone-fill fs-5 flex-shrink-0" style="color: #facc15;"></i>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $noTelepon) ?>" target="_blank" class="text-white text-decoration-none fw-normal" style="font-size: 0.9rem; color: #ffffff !important;">
                            <?= htmlspecialchars($noTelepon) ?>
                        </a>
                    </li>
                    
                    <!-- Email -->
                    <li class="d-flex align-items-center gap-3 mb-3">
                        <i class="bi bi-envelope-fill fs-5 flex-shrink-0" style="color: #facc15;"></i>
                        <a href="mailto:<?= htmlspecialchars($emailDesa) ?>" class="text-white text-decoration-none" style="font-size: 0.9rem; color: #ffffff !important;">
                            <?= htmlspecialchars($emailDesa) ?>
                        </a>
                    </li>
                    
                </ul>
            </div>
            
        </div>
    </div>
    
    <!-- FOOTER BOTTOM / COPYRIGHT -->
    <div class="footer-bottom-custom py-3 border-top border-white border-opacity-10" style="background: rgba(0, 0, 0, 0.2) !important;">
        <div class="container">
            <div class="row align-items-center g-2 text-white" style="font-size: 0.85rem; color: #ffffff !important;">
                <div class="col-md-6 text-center text-md-start">
                    &copy; <?= date('Y') ?> Pemerintah Pekon Kampung Jawa. Semua Hak Dilindungi.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat, Lampung
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
