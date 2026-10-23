<?php
// Script to generate high quality JPEG images for Berita, Galeri & Kepala Pekon

$fontBold = 'C:/Windows/Fonts/segoeuib.ttf';
$fontRegular = 'C:/Windows/Fonts/segoeui.ttf';
if (!file_exists($fontBold)) {
    $fontBold = 'C:/Windows/Fonts/arialbd.ttf';
    $fontRegular = 'C:/Windows/Fonts/arial.ttf';
}

function hexToRgb($hex) {
    $hex = ltrim($hex, '#');
    return [
        hexdec(substr($hex, 0, 2)),
        hexdec(substr($hex, 2, 2)),
        hexdec(substr($hex, 4, 2))
    ];
}

function createBanner($outputPath, $category, $title, $subtitle, $colorTopHex, $colorBottomHex, $icon = "★") {
    global $fontBold, $fontRegular;
    
    $width = 1200;
    $height = 750;
    $img = imagecreatetruecolor($width, $height);
    imageantialias($img, true);

    $rgbTop = hexToRgb($colorTopHex);
    $rgbBottom = hexToRgb($colorBottomHex);

    // Render Gradient Background
    for ($y = 0; $y < $height; $y++) {
        $factor = $y / $height;
        $r = (int)($rgbTop[0] * (1 - $factor) + $rgbBottom[0] * $factor);
        $g = (int)($rgbTop[1] * (1 - $factor) + $rgbBottom[1] * $factor);
        $b = (int)($rgbTop[2] * (1 - $factor) + $rgbBottom[2] * $factor);
        $col = imagecolorallocate($img, $r, $g, $b);
        imageline($img, 0, $y, $width, $y, $col);
    }

    // Overlay grid pattern
    $gridColor = imagecolorallocatealpha($img, 255, 255, 255, 118);
    for ($x = 0; $x < $width; $x += 60) {
        imageline($img, $x, 0, $x, $height, $gridColor);
    }
    for ($y = 0; $y < $height; $y += 60) {
        imageline($img, 0, $y, $width, $y, $gridColor);
    }

    // Circles decorative
    $circleColor1 = imagecolorallocatealpha($img, 255, 255, 255, 115);
    $circleColor2 = imagecolorallocatealpha($img, 255, 255, 255, 120);
    imagefilledellipse($img, 980, 150, 400, 400, $circleColor1);
    imagefilledellipse($img, 120, 600, 500, 500, $circleColor2);

    // Center Badge Circle
    $badgeBg = imagecolorallocatealpha($img, 255, 255, 255, 105);
    imagefilledellipse($img, 600, 240, 180, 180, $badgeBg);
    $gold = imagecolorallocate($img, 245, 158, 11);
    imagesetthickness($img, 4);
    imageellipse($img, 600, 240, 180, 180, $gold);
    imagesetthickness($img, 1);

    // Bottom dark card bar
    $barBg = imagecolorallocatealpha($img, 10, 15, 25, 30);
    imagefilledrectangle($img, 0, 490, $width, $height, $barBg);

    // Gold Accent Line
    imagefilledrectangle($img, 0, 486, $width, 490, $gold);

    // Category Tag Pill
    imagefilledrectangle($img, 60, 60, 360, 110, $gold);
    $tagTextCol = imagecolorallocate($img, 15, 23, 42);
    imagettftext($img, 16, 0, 85, 95, $tagTextCol, $fontBold, strtoupper($category));

    // Texts
    $white = imagecolorallocate($img, 255, 255, 255);
    $lightGray = imagecolorallocate($img, 226, 232, 240);

    // Center Icon / Symbol in Badge
    imagettftext($img, 56, 0, 570, 268, $gold, $fontBold, $icon);

    // Main Title
    imagettftext($img, 30, 0, 60, 560, $white, $fontBold, $title);

    // Subtitle
    imagettftext($img, 18, 0, 60, 630, $lightGray, $fontRegular, $subtitle);

    // Footer Branding
    $brandCol = imagecolorallocatealpha($img, 255, 255, 255, 50);
    imagettftext($img, 14, 0, 60, 710, $brandCol, $fontRegular, "PEMERINTAH PEKON KAMPUNG JAWA • KEC. PESISIR TENGAH • KAB. PESISIR BARAT");

    imagejpeg($img, $outputPath, 92);
    imagedestroy($img);
}

// 1. Generate Berita Images
@mkdir('uploads/berita', 0777, true);
createBanner('uploads/berita/berita_1.jpg', 'Pelayanan Publik', 'Layanan Administrasi Surat Digital Pekon', 'Kemudahan pengajuan surat keterangan dan dokumen warga secara daring', '#092416', '#165b37', '§');
createBanner('uploads/berita/berita_2.jpg', 'Bantuan Sosial', 'Penyaluran BLT Dana Desa Kampung Jawa', 'Transparan dan tepat sasaran bagi keluarga penerima manfaat', '#1e3a8a', '#2563eb', '$');
createBanner('uploads/berita/berita_3.jpg', 'Kegiatan Warga', 'Gotong Royong & Kerja Bakti Pekon', 'Meningkatkan kebersihan fasilitas umum dan mempererat silaturahmi warga', '#047857', '#10b981', '#');
createBanner('uploads/berita/berita_4.jpg', 'Pemerintahan', 'Musrenbang Pekon Kampung Jawa', 'Musyawarah perencanaan pembangunan pekon untuk tahun anggaran mendatang', '#4338ca', '#6366f1', '@');
createBanner('uploads/berita/berita_5.jpg', 'Kesehatan Warga', 'Pelayanan Posyandu Balita & Lansia', 'Pemeriksaan berkala tumbuh kembang balita dan kesehatan lansia pekon', '#9d174d', '#db2777', '+');

// 2. Generate Galeri Images
@mkdir('uploads/galeri', 0777, true);
createBanner('uploads/galeri/galeri_1.jpg', 'Fasilitas Desa', 'Balai Pekon Kampung Jawa', 'Pusat pelayanan administrasi dan balai musyawarah masyarakat pekon', '#0f3923', '#1e5e3a', 'H');
createBanner('uploads/galeri/galeri_2.jpg', 'Musyawarah', 'Rapat Koordinasi Aparatur Pemerintahan Pekon', 'Peningkatan kapasitas perangkat desa dalam memberikan pelayanan prima', '#0369a1', '#0284c7', 'M');
createBanner('uploads/galeri/galeri_3.jpg', 'Potensi Wisata', 'Keindahan Panorama Alam Pesisir Barat', 'Potensi bahari dan panorama asri persawahan di Pekon Kampung Jawa', '#0f766e', '#14b8a6', '*');
createBanner('uploads/galeri/galeri_4.jpg', 'Pemberdayaan UMKM', 'Sentra Usaha & Kerajinan Warga Pekon', 'Mendorong kemandirian ekonomi keluarga melalui UMKM dan produk lokal', '#b45309', '#f59e0b', '&');
createBanner('uploads/galeri/galeri_5.jpg', 'Lingkungan Hidup', 'Aksi Peduli Lingkungan & Kebersihan', 'Kegiatan pembersihan aliran drainase dan penghijauan pekon', '#15803d', '#22c55e', '#');
createBanner('uploads/galeri/galeri_6.jpg', 'Kesehatan', 'Pos Pelayanan Terpadu & Vaksinasi Warga', 'Layanan kesehatan jemput bola bagi seluruh warga masyarakat Kampung Jawa', '#be123c', '#f43f5e', '+');

// 3. Generate Avatar Kepala Pekon
$w = 400; $h = 400;
$imgK = imagecreatetruecolor($w, $h);
$darkGreen = imagecolorallocate($imgK, 15, 57, 35);
$gold = imagecolorallocate($imgK, 245, 158, 11);
$white = imagecolorallocate($imgK, 255, 255, 255);
$suitCol = imagecolorallocate($imgK, 30, 41, 59);
$skinCol = imagecolorallocate($imgK, 243, 202, 163);

imagefilledrectangle($imgK, 0, 0, $w, $h, $darkGreen);
imagefilledellipse($imgK, 200, 140, 150, 150, $gold);
imagefilledellipse($imgK, 200, 140, 130, 130, $skinCol);

// Suit & Shoulders
imagefilledellipse($imgK, 200, 360, 320, 200, $suitCol);
// Shirt
$shirtPoints = [180, 200, 220, 200, 200, 270];
imagefilledpolygon($imgK, $shirtPoints, $white);
// Tie
$tieCol = imagecolorallocate($imgK, 220, 38, 38);
$tiePoints = [195, 210, 205, 210, 208, 280, 200, 295, 192, 280];
imagefilledpolygon($imgK, $tiePoints, $tieCol);

imagejpeg($imgK, 'uploads/galeri/kepala_pekon.jpg', 95);
imagedestroy($imgK);

echo "SUCCESS_GENERATED\n";
