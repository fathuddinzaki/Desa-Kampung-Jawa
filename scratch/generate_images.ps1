Add-Type -AssemblyName System.Drawing

function Create-CardImage {
    param(
        [string]$outputPath,
        [string]$category,
        [string]$title,
        [string]$subtitle,
        [System.Drawing.Color]$color1,
        [System.Drawing.Color]$color2,
        [string]$iconSymbol
    )
    
    $width = 1200
    $height = 750
    $bmp = New-Object System.Drawing.Bitmap $width, $height
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    $g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::AntiAliasGridFit
    
    # Background Gradient
    $rect = New-Object System.Drawing.Rectangle 0, 0, $width, $height
    $brush = New-Object System.Drawing.Drawing2D.LinearGradientBrush $rect, $color1, $color2, 45.0
    $g.FillRectangle($brush, $rect)
    $brush.Dispose()
    
    # Subtle geometric decorative elements / rings
    $alphaPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(35, 255, 255, 255)), 4
    $g.DrawEllipse($alphaPen, 850, -100, 450, 450)
    $g.DrawEllipse($alphaPen, 920, -30, 310, 310)
    $g.DrawEllipse($alphaPen, -150, 400, 500, 500)
    $alphaPen.Dispose()
    
    # Overlay wave / bottom bar
    $waveBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(70, 0, 0, 0))
    $g.FillRectangle($waveBrush, 0, 520, $width, 230)
    $waveBrush.Dispose()
    
    $accentBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(245, 158, 11))
    $g.FillRectangle($accentBrush, 0, 514, $width, 6)
    $accentBrush.Dispose()

    # Category Pill Badge
    $badgeBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(230, 245, 158, 11))
    $g.FillRectangle($badgeBrush, 80, 80, 260, 48)
    $badgeBrush.Dispose()
    
    $fontBadge = New-Object System.Drawing.Font "Segoe UI", 16, [System.Drawing.FontStyle]::Bold
    $badgeTextBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(15, 23, 42))
    $g.DrawString($category.ToUpper(), $fontBadge, $badgeTextBrush, 95, 90)
    $fontBadge.Dispose()
    $badgeTextBrush.Dispose()

    # Icon circle in upper right
    $iconBgBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(40, 255, 255, 255))
    $g.FillEllipse($iconBgBrush, 1000, 70, 110, 110)
    $iconBgBrush.Dispose()
    
    $iconFont = New-Object System.Drawing.Font "Segoe UI Symbol", 42, [System.Drawing.FontStyle]::Bold
    $iconBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $formatCenter = New-Object System.Drawing.StringFormat
    $formatCenter.Alignment = [System.Drawing.StringAlignment]::Center
    $formatCenter.LineAlignment = [System.Drawing.StringAlignment]::Center
    $iconRect = New-Object System.Drawing.RectangleF 1000, 70, 110, 110
    $g.DrawString($iconSymbol, $iconFont, $iconBrush, $iconRect, $formatCenter)
    $iconFont.Dispose()
    $iconBrush.Dispose()

    # Central / Main Visual Icon
    $centerIconBg = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(45, 255, 255, 255))
    $g.FillEllipse($centerIconBg, 520, 180, 160, 160)
    $centerIconBg.Dispose()
    
    $centerPen = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(120, 255, 255, 255)), 3
    $g.DrawEllipse($centerPen, 520, 180, 160, 160)
    $centerPen.Dispose()

    $mainIconFont = New-Object System.Drawing.Font "Segoe UI Symbol", 60, [System.Drawing.FontStyle]::Bold
    $mainIconBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(254, 240, 138))
    $mainIconRect = New-Object System.Drawing.RectangleF 520, 180, 160, 160
    $g.DrawString($iconSymbol, $mainIconFont, $mainIconBrush, $mainIconRect, $formatCenter)
    $mainIconFont.Dispose()
    $mainIconBrush.Dispose()

    # Title Text
    $fontTitle = New-Object System.Drawing.Font "Segoe UI", 32, [System.Drawing.FontStyle]::Bold
    $titleBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
    $titleRect = New-Object System.Drawing.RectangleF 80, 545, 1040, 100
    $g.DrawString($title, $fontTitle, $titleBrush, $titleRect)
    $fontTitle.Dispose()
    $titleBrush.Dispose()
    
    # Subtitle Text
    $fontSub = New-Object System.Drawing.Font "Segoe UI", 18, [System.Drawing.FontStyle]::Regular
    $subBrush = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(210, 255, 255, 255))
    $g.DrawString($subtitle, $fontSub, $subBrush, 80, 660)
    $fontSub.Dispose()
    $subBrush.Dispose()

    # Save as high quality JPEG
    $encoder = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq "image/jpeg" }
    $encoderParams = New-Object System.Drawing.Imaging.EncoderParameters 1
    $encoderParams.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter ([System.Drawing.Imaging.Encoder]::Quality, [long]95)
    
    $bmp.Save($outputPath, $encoder, $encoderParams)
    $encoderParams.Dispose()
    $g.Dispose()
    $bmp.Dispose()
}

# Create directory if not exists
if (!(Test-Path "uploads/berita")) { New-Item -ItemType Directory -Path "uploads/berita" -Force }
if (!(Test-Path "uploads/galeri")) { New-Item -ItemType Directory -Path "uploads/galeri" -Force }

# 1. Berita Images
Create-CardImage "uploads/berita/berita_1.jpg" "Pelayanan Publik" "Layanan Administrasi Surat Online Pekon" "Kemudahan pengajuan surat keterangan dan dokumen warga secara digital" ([System.Drawing.Color]::FromArgb(15, 57, 35)) ([System.Drawing.Color]::FromArgb(22, 91, 55)) ([char]0x2709)
Create-CardImage "uploads/berita/berita_2.jpg" "Bantuan Sosial" "Penyaluran BLT Dana Desa Kampung Jawa" "Penyaluran bantuan langsung tunai kepada warga penerima manfaat" ([System.Drawing.Color]::FromArgb(30, 58, 138)) ([System.Drawing.Color]::FromArgb(37, 99, 235)) ([char]0x272A)
Create-CardImage "uploads/berita/berita_3.jpg" "Kegiatan Warga" "Gotong Royong & Kerja Bakti Pekon" "Membangun kekompakan warga membersihkan lingkungan dan fasilitas umum" ([System.Drawing.Color]::FromArgb(4, 120, 87)) ([System.Drawing.Color]::FromArgb(16, 185, 129)) ([char]0x273F)
Create-CardImage "uploads/berita/berita_4.jpg" "Pemerintahan" "Musyawarah Perencanaan Pembangunan Pekon" "Menyusun arah program pembangunan infrastruktur dan pemberdayaan ekonomi desa" ([System.Drawing.Color]::FromArgb(67, 56, 202)) ([System.Drawing.Color]::FromArgb(99, 102, 241)) ([char]0x2699)
Create-CardImage "uploads/berita/berita_5.jpg" "Kesehatan Warga" "Pelayanan Posyandu Balita & Lansia" "Pemeriksaan kesehatan rutin, imunisasi, dan penimbangan balita terpadu" ([System.Drawing.Color]::FromArgb(190, 24, 93)) ([System.Drawing.Color]::FromArgb(236, 72, 153)) ([char]0x2665)

# 2. Galeri Images
Create-CardImage "uploads/galeri/galeri_1.jpg" "Fasilitas Desa" "Balai Pekon Kampung Jawa" "Pusat pelayanan administrasi dan pusat kegiatan masyarakat pekon" ([System.Drawing.Color]::FromArgb(15, 57, 35)) ([System.Drawing.Color]::FromArgb(30, 80, 50)) ([char]0x2302)
Create-CardImage "uploads/galeri/galeri_2.jpg" "Musyawarah" "Rapat Koordinasi Aparatur Desa" "Pertemuan rutin perangkat pekon dalam meningkatkan mutu pelayanan warga" ([System.Drawing.Color]::FromArgb(3, 105, 161)) ([System.Drawing.Color]::FromArgb(2, 132, 199)) ([char]0x2611)
Create-CardImage "uploads/galeri/galeri_3.jpg" "Potensi Alam" "Keindahan Alam Pesisir Barat" "Panorama pesisir pantai dan perkebunan asri di wilayah Kampung Jawa" ([System.Drawing.Color]::FromArgb(13, 148, 136)) ([System.Drawing.Color]::FromArgb(20, 184, 166)) ([char]0x2600)
Create-CardImage "uploads/galeri/galeri_4.jpg" "Pemberdayaan UMKM" "Sentra Usaha & Kerajinan Warga" "Pengembangan produk lokal unggulan dan usaha mikro masyarakat pekon" ([System.Drawing.Color]::FromArgb(180, 83, 9)) ([System.Drawing.Color]::FromArgb(217, 119, 6)) ([char]0x2728)
Create-CardImage "uploads/galeri/galeri_5.jpg" "Lingkungan Hidup" "Aksi Bersih Lingkungan Pekon" "Kegiatan rutin warga merawat kebersihan saluran irigasi dan ruang terbuka" ([System.Drawing.Color]::FromArgb(21, 128, 61)) ([System.Drawing.Color]::FromArgb(34, 197, 94)) ([char]0x2741)
Create-CardImage "uploads/galeri/galeri_6.jpg" "Kesehatan Masyarakat" "Pos Pelayanan Terpadu Pekon" "Layanan kesehatan ibu, anak, dan lansia secara berkala oleh bidan desa" ([System.Drawing.Color]::FromArgb(159, 18, 57)) ([System.Drawing.Color]::FromArgb(225, 29, 72)) ([char]0x2665)

# 3. Kepala Pekon Portrait Avatar
$kWidth = 400
$kHeight = 400
$kBmp = New-Object System.Drawing.Bitmap $kWidth, $kHeight
$kG = [System.Drawing.Graphics]::FromImage($kBmp)
$kG.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$kRect = New-Object System.Drawing.Rectangle 0, 0, $kWidth, $kHeight
$kBrush = New-Object System.Drawing.Drawing2D.LinearGradientBrush $kRect, ([System.Drawing.Color]::FromArgb(15, 57, 35)), ([System.Drawing.Color]::FromArgb(22, 91, 55)), 45.0
$kG.FillRectangle($kBrush, $kRect)
$kBrush.Dispose()

$kCircle = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(245, 158, 11))
$kG.FillEllipse($kCircle, 140, 70, 120, 120)
$kCircle.Dispose()

$kHead = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(254, 240, 138))
$kG.FillEllipse($kHead, 150, 80, 100, 100)
$kHead.Dispose()

$kBody = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(245, 158, 11))
$kG.FillPie($kBody, 90, 190, 220, 200, 180, 180)
$kBody.Dispose()

$kSuit = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(30, 41, 59))
$kG.FillPie($kSuit, 100, 200, 200, 180, 180, 180)
$kSuit.Dispose()

$kShirt = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
$point1 = New-Object System.Drawing.Point 180, 200
$point2 = New-Object System.Drawing.Point 220, 200
$point3 = New-Object System.Drawing.Point 200, 260
$points = [System.Drawing.Point[]]@($point1, $point2, $point3)
$kG.FillPolygon($kShirt, $points)
$kShirt.Dispose()

$kTie = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(220, 38, 38))
$t1 = New-Object System.Drawing.Point 195, 210
$t2 = New-Object System.Drawing.Point 205, 210
$t3 = New-Object System.Drawing.Point 208, 270
$t4 = New-Object System.Drawing.Point 200, 285
$t5 = New-Object System.Drawing.Point 192, 270
$tPoints = [System.Drawing.Point[]]@($t1, $t2, $t3, $t4, $t5)
$kG.FillPolygon($kTie, $tPoints)
$kTie.Dispose()

$kBmp.Save("uploads/galeri/kepala_pekon.jpeg", [System.Drawing.Imaging.ImageFormat]::Jpeg)
$kG.Dispose()
$kBmp.Dispose()

Write-Output "GENERATION_COMPLETE"
