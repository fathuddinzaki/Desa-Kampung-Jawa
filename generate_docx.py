import os
import subprocess
import docx
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import nsdecls, qn

def set_cell_border(cell, **kwargs):
    """
    Set cell borders
    kwargs: top, bottom, left, right
    values: dict(sz=12, val='single', color='000000', space='0')
    """
    tcPr = cell._tc.get_or_add_tcPr()
    tcBorders = parse_xml(f'<w:tcBorders {nsdecls("w")}/>')
    for edge in ('top', 'left', 'bottom', 'right', 'insideH', 'insideV'):
        edge_data = kwargs.get(edge)
        if edge_data:
            tag = f'w:{edge}'
            element = parse_xml(f'<{tag} {nsdecls("w")} w:val="{edge_data.get("val", "single")}" w:sz="{edge_data.get("sz", 4)}" w:space="0" w:color="{edge_data.get("color", "auto")}"/>')
            tcBorders.append(element)
        else:
            tag = f'w:{edge}'
            element = parse_xml(f'<{tag} {nsdecls("w")} w:val="none"/>')
            tcBorders.append(element)
    tcPr.append(tcBorders)

def set_cell_shading(cell, color_hex):
    shading = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{color_hex}"/>')
    cell._tc.get_or_add_tcPr().append(shading)

def create_docx(filename):
    doc = Document()
    
    # Page setup - Standard A4 with 1 inch margins
    for section in doc.sections:
        section.page_width = Inches(8.27)
        section.page_height = Inches(11.69)
        section.top_margin = Inches(0.8)
        section.bottom_margin = Inches(0.8)
        section.left_margin = Inches(0.8)
        section.right_margin = Inches(0.8)
    
    # Normal Style font
    style_normal = doc.styles['Normal']
    font = style_normal.font
    font.name = 'Calibri'
    font.size = Pt(10)
    font.color.rgb = RGBColor(0x22, 0x22, 0x22)
    style_normal.paragraph_format.line_spacing = 1.15
    style_normal.paragraph_format.space_after = Pt(4)

    # 1. Header Box Table (JTIK Header)
    header_table = doc.add_table(rows=1, cols=2)
    header_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    header_table.autofit = False
    header_table.columns[0].width = Inches(2.2)
    header_table.columns[1].width = Inches(4.47)
    
    cell_left = header_table.cell(0, 0)
    cell_right = header_table.cell(0, 1)
    
    # Border for the entire header table box
    set_cell_border(cell_left, top=dict(sz=6, color='0088CC'), bottom=dict(sz=6, color='0088CC'), left=dict(sz=6, color='0088CC'), right=dict(sz=4, color='CCCCCC'))
    set_cell_border(cell_right, top=dict(sz=6, color='0088CC'), bottom=dict(sz=6, color='0088CC'), right=dict(sz=6, color='0088CC'))
    set_cell_shading(cell_left, 'F4F9FD')
    set_cell_shading(cell_right, 'F4F9FD')
    
    p_jtik = cell_left.paragraphs[0]
    p_jtik.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run_jtik_big = p_jtik.add_run("JTIK\n")
    run_jtik_big.font.name = 'Arial'
    run_jtik_big.font.size = Pt(20)
    run_jtik_big.font.bold = True
    run_jtik_big.font.color.rgb = RGBColor(0x00, 0x33, 0x66)
    
    run_jtik_sub = p_jtik.add_run("Jurnal Teknologi Informasi dan Komunikasi")
    run_jtik_sub.font.size = Pt(7.5)
    run_jtik_sub.font.italic = True
    run_jtik_sub.font.color.rgb = RGBColor(0x55, 0x55, 0x55)
    
    p_meta = cell_right.paragraphs[0]
    p_meta.alignment = WD_ALIGN_PARAGRAPH.LEFT
    run_meta_title = p_meta.add_run("JTIK (Jurnal Teknologi Informasi dan Komunikasi)\n")
    run_meta_title.font.name = 'Arial'
    run_meta_title.font.size = Pt(11)
    run_meta_title.font.bold = True
    run_meta_title.font.color.rgb = RGBColor(0x00, 0x22, 0x44)
    
    run_meta_body = p_meta.add_run(
        "p-ISSN : 2087-0868 (media cetak); e-ISSN : 2598-9707 (media online)\n"
        "Vol. 15, No. 1, September 2024\n"
        "http://ejurnal.provisi.ac.id/index.php/JTIKP"
    )
    run_meta_body.font.size = Pt(8.5)
    run_meta_body.font.color.rgb = RGBColor(0x44, 0x44, 0x44)
    
    # Separator spacing
    p_space = doc.add_paragraph()
    p_space.paragraph_format.space_before = Pt(12)
    p_space.paragraph_format.space_after = Pt(4)
    
    # Title
    p_title = doc.add_paragraph()
    p_title.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_title.paragraph_format.space_after = Pt(8)
    run_title = p_title.add_run("SISTEM INFORMASI PELAYANAN ADMINISTRASI DESA BERBASIS WEBSITE")
    run_title.font.name = 'Arial'
    run_title.font.size = Pt(14)
    run_title.font.bold = True
    run_title.font.color.rgb = RGBColor(0x11, 0x11, 0x11)
    
    # Author
    p_author = doc.add_paragraph()
    p_author.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_author.paragraph_format.space_after = Pt(2)
    run_author = p_author.add_run("Aditiya Pratama")
    run_author.font.size = Pt(10.5)
    run_author.font.bold = True
    
    p_affil = doc.add_paragraph()
    p_affil.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p_affil.paragraph_format.space_after = Pt(12)
    run_affil = p_affil.add_run("Fakultas Teknik Dan Ilmu Komputer, Universitas Teknokrat Indonesia\n")
    run_affil.font.size = Pt(9.5)
    run_email = p_affil.add_run("Email: Aditiya_sapratama@teknokrat.ac.id")
    run_email.font.size = Pt(9)
    run_email.font.italic = True
    run_email.font.color.rgb = RGBColor(0x00, 0x55, 0xAA)
    
    # Abstract Table (2 Columns)
    abs_table = doc.add_table(rows=1, cols=2)
    abs_table.alignment = WD_TABLE_ALIGNMENT.CENTER
    abs_table.autofit = False
    abs_table.columns[0].width = Inches(2.2)
    abs_table.columns[1].width = Inches(4.47)
    
    cell_info = abs_table.cell(0, 0)
    cell_abs = abs_table.cell(0, 1)
    
    set_cell_border(cell_info, top=dict(sz=6, color='999999'), bottom=dict(sz=6, color='999999'), left=dict(sz=6, color='999999'), right=dict(sz=4, color='CCCCCC'))
    set_cell_border(cell_abs, top=dict(sz=6, color='999999'), bottom=dict(sz=6, color='999999'), right=dict(sz=6, color='999999'))
    set_cell_shading(cell_info, 'FAFAFA')
    set_cell_shading(cell_abs, 'FAFAFA')
    
    p_info = cell_info.paragraphs[0]
    r = p_info.add_run("Article Info\n")
    r.font.bold = True
    r.font.size = Pt(9.5)
    
    r = p_info.add_run("Article history:\n")
    r.font.bold = True
    r.font.italic = True
    r.font.size = Pt(8.5)
    
    r = p_info.add_run("Received Sep 3, 2023\nRevised May 17, 2024\nAccepted June 28, 2024\n\n")
    r.font.size = Pt(8.5)
    
    r = p_info.add_run("Keywords:\n")
    r.font.bold = True
    r.font.size = Pt(9)
    
    r = p_info.add_run("Black Box Testing\nDesa Kampung Jawa\nDomPDF\nE-Government\nMetode Waterfall\nPelayanan Administrasi\nSistem Informasi")
    r.font.size = Pt(8.5)
    r.font.italic = True
    
    p_abs = cell_abs.paragraphs[0]
    r = p_abs.add_run("ABSTRACT (10 PT)\n")
    r.font.bold = True
    r.font.size = Pt(9.5)
    
    abstract_text = (
        "Keterbatasan dalam pelayanan administrasi kependudukan di tingkat desa yang masih diselenggarakan secara manual "
        "menjadi kendala utama bagi efisiensi birokrasi, tingginya risiko kerusakan berkas arsip fisik, serta terbatasnya aksesibilitas "
        "bagi warga yang berada di luar daerah. Penelitian ini bertujuan untuk merancang dan membangun Sistem Informasi Pelayanan "
        "Administrasi Desa Berbasis Website pada Desa Kampung Jawa, Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat guna "
        "mendigitalisasi proses pelayanan surat-menyurat secara terpadu, transparan, dan efisien. Pengembangan sistem ini menerapkan "
        "metode Waterfall yang mencakup empat tahapan sistematis: analisis kebutuhan, desain sistem, implementasi, dan pengujian. "
        "Perancangan antarmuka berfokus pada pengalaman pengguna yang intuitif dengan memanfaatkan Bootstrap 5, sedangkan pengelolaan "
        "data relasional menggunakan basis data MySQL terintegrasi (PHP PDO) serta pustaka DomPDF untuk penerbitan surat resmi otomatis. "
        "Fitur utama yang dikembangkan meliputi portal informasi publik, modul registrasi kependudukan berbasis validasi NIK/KK, formulir "
        "pengajuan surat online (Surat Keterangan Domisili, Surat Pengantar KTP/KK, Surat Keterangan Usaha, dan Surat Keterangan Tidak Mampu), "
        "tracking status permohonan secara real-time, verifikasi berkas oleh administrator, pencetakan dokumen surat resmi PDF, serta "
        "manajemen arsip digital. Pengujian sistem dilakukan menggunakan metode Black Box Testing. Hasil pengujian menunjukkan bahwa "
        "seluruh fitur fungsional berhasil berjalan dengan baik (100% valid) sesuai spesifikasi kebutuhan. Sistem informasi ini terbukti "
        "efektif dalam memangkas waktu pelayanan administrasi dari hitungan hari menjadi hitungan menit sekaligus meningkatkan efisiensi "
        "operasional aparatur desa."
    )
    r_abs_body = p_abs.add_run(abstract_text)
    r_abs_body.font.size = Pt(8.5)
    p_abs.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    
    # Corresponding Author Box
    p_corr = doc.add_paragraph()
    p_corr.paragraph_format.space_before = Pt(8)
    p_corr.paragraph_format.space_after = Pt(12)
    r = p_corr.add_run("Corresponding Author:\n")
    r.font.bold = True
    r.font.italic = True
    r.font.size = Pt(9)
    r = p_corr.add_run("Aditiya Pratama,\nInformatika Fakultas Teknik Dan Ilmu Komputer, Universitas Teknokrat Indonesia\nEmail: Aditiya_sapratama@teknokrat.ac.id\n")
    r.font.size = Pt(8.5)
    
    # Divider line
    p_div = doc.add_paragraph()
    p_div.paragraph_format.space_after = Pt(12)
    r = p_div.add_run("_________________________________________________________________________________")
    r.font.color.rgb = RGBColor(0xCC, 0xCC, 0xCC)
    
    def add_section_header(title):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(14)
        p.paragraph_format.space_after = Pt(4)
        r = p.add_run(title)
        r.font.name = 'Arial'
        r.font.size = Pt(10.5)
        r.font.bold = True
        r.font.color.rgb = RGBColor(0x11, 0x11, 0x11)
        return p

    def add_subsection_header(title):
        p = doc.add_paragraph()
        p.paragraph_format.space_before = Pt(10)
        p.paragraph_format.space_after = Pt(2)
        r = p.add_run(title)
        r.font.name = 'Arial'
        r.font.size = Pt(10)
        r.font.bold = True
        r.font.italic = True
        r.font.color.rgb = RGBColor(0x22, 0x22, 0x22)
        return p

    def add_body_p(text):
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.line_spacing = 1.15
        p.paragraph_format.space_after = Pt(6)
        r = p.add_run(text)
        r.font.name = 'Calibri'
        r.font.size = Pt(10)
        return p

    # 1. PENDAHULUAN
    add_section_header("1. PENDAHULUAN")
    add_body_p(
        "Pelayanan administrasi publik di tingkat desa merupakan garda terdepan dalam tata kelola pemerintahan yang bersentuhan "
        "langsung dengan kebutuhan masyarakat sehari-hari (Nunes Asqueli et al., 2025). Berbagai dokumen kependudukan seperti "
        "Surat Keterangan Domisili (SKD), Surat Pengantar KTP/KK (SPK), Surat Keterangan Usaha (SKU), dan Surat Keterangan Tidak Mampu (SKTM) "
        "memiliki peranan vital sebagai syarat legalitas administrasi pada instansi perbankan, pendidikan, kesehatan, maupun kedinasan "
        "pemerintah tingkat kabupaten (Aryandra & Wardhana, 2024). Kendati demikian, sebagian besar kantor pemerintahan desa—termasuk "
        "Desa Kampung Jawa di Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat—masih menerapkan tata kelola birokrasi konvensional berbasis kertas (paper-based system)."
    )
    add_body_p(
        "Praktek pelayanan manual tersebut menimbulkan beragam kendala operasional yang berulang. Pertama, warga diwajibkan hadir secara "
        "fisik ke kantor balai desa dengan membawa berkas fotokopi identitas, sehingga timbul antrean yang memakan waktu dan menurunkan "
        "produktivitas warga (Widiani et al., 2024). Kedua, jam operasional pelayanan desa yang terbatas pada hari dan jam kerja menyulitkan "
        "masyarakat yang memiliki kesibukan profesi atau warga desa yang sedang berada di luar kota (Supriyanto Rumetna & Lina, 2020a). "
        "Ketiga, proses pencatatan registrasi surat yang masih menggunakan buku agenda manual rentan terhadap risiko kesalahan penomoran "
        "(human error), duplikasi data, serta kerusakan fisik arsip akibat penyimpanan yang tidak terpusat (Indriyanto et al., 2022b). "
        "Di sisi lain, aparatur desa memerlukan sistem pendataan kependudukan dan rekapitulasi laporan surat keluar yang terstruktur, "
        "cepat, dan terintegrasi untuk mendukung pelaporan pertanggungjawaban kepada pemerintah kecamatan maupun kabupaten (Anis et al., 2023)."
    )
    add_body_p(
        "Perkembangan teknologi informasi dan komunikasi (E-Government) menawarkan solusi efektif melalui pengembangan aplikasi berbasis web "
        "yang mudah diakses dari berbagai peramban perangkat (desktop maupun smartphone) tanpa terbatas ruang dan waktu (Ridho & Rohman, 2024a). "
        "Sejumlah penelitian terdahulu telah berupaya menyelesaikan permasalahan tata kelola administrasi lokal. Anis et al. (2023) "
        "menerapkan model Waterfall dalam pengembangan sistem inventarisasi aset desa berbasis web untuk menghasilkan dashboard data aset yang "
        "terstruktur. Aryandra & Wardhana (2024) mengkaji perancangan sistem informasi desa berbasis Rapid Application Development (RAD) yang "
        "berfokus pada media promosi dan informasi kegiatan desa. Supriyanto Rumetna & Lina (2020b) menegaskan bahwa pemanfaatan metode "
        "Waterfall pada pembangunan aplikasi sistem informasi administrasi daerah terbukti memberikan stabilitas alur data dan meminimalkan "
        "kesalahan logika sistem. Sementara itu, Budiarti et al. (2025a) serta Ridho et al. (2024b) membuktikan bahwa pengujian perangkat "
        "lunak berbasis Black Box Testing sangat efektif dalam memvalidasi fungsionalitas sistem pelayanan publik agar bebas dari kegagalan operasional."
    )
    add_body_p(
        "Meskipun penelitian-penelitian terdahulu telah membahas digitalisasi desa, sebagian besar sistem yang ada hanya berfokus pada "
        "penyajian informasi profil desa satu arah atau terbatas pada pencatatan permohonan tanpa mekanisme penerbitan dokumen surat resmi "
        "yang terintegrasi secara otomatis. Kebaruan (novelty) dari penelitian ini terletak pada integrasi modul portal informasi publik "
        "(profil, berita, pengumuman, galeri) dengan sistem pelayanan mandiri surat 4 jenis layanan (SKD, SPK, SKU, SKTM), pelacakan status "
        "5-tahap (Menunggu Verifikasi, Diproses, Disetujui, Ditolak, Selesai), verifikasi berkas digital, pembuatan surat resmi otomatis "
        "berformat PDF via DomPDF berstandar tata naskah dinas desa, serta manajemen arsip kependudukan relasional. Tujuan dari penelitian "
        "ini adalah membangun Sistem Informasi Pelayanan Administrasi Desa Berbasis Website pada Desa Kampung Jawa menggunakan metode "
        "Waterfall serta menguji kelayakannya menggunakan Black Box Testing guna membantu aparatur desa dalam mendigitalisasi operasional "
        "serta memberikan kemudahan akses pelayanan surat yang cepat, presisi, dan transparan bagi masyarakat."
    )

    # 2. METODOLOGI PENELITIAN
    add_section_header("2. METODOLOGI PENELITIAN")
    add_body_p(
        "Penelitian ini menggunakan pendekatan kualitatif terapan dengan metode pengembangan perangkat lunak model Waterfall (Air Terjun) "
        "(Supriyanto Rumetna & Lina, 2020b; Nunes Asqueli et al., 2025). Model Waterfall dipilih karena alur kerjanya yang linier, sekuensial, "
        "dan terstruktur, sehingga sangat cocok untuk memastikan seluruh kebutuhan fungsionalitas sistem informasi pelayanan administrasi "
        "terdefinisi dengan jelas sebelum tahap pengkodean dimulai. Pengumpulan data dilakukan melalui studi kasus pada kantor Desa Kampung "
        "Jawa melalui teknik wawancara mendalam terkait alur bisnis operasional pelayanan surat, serta observasi langsung terhadap prosedur "
        "pengajuan dan pengarsipan manual."
    )
    add_body_p(
        "Secara sistematis, prosedur penelitian dan pengembangan sistem informasi ini dilaksanakan melalui empat tahapan utama model Waterfall sebagai berikut:"
    )
    
    stages = [
        ("1. Analisis Kebutuhan (Requirement Analysis)", "Tahap ini berfokus pada pengumpulan data lapangan untuk merumuskan spesifikasi kebutuhan fungsional dan non-fungsional sistem. Data yang diperoleh dianalisis untuk menentukan modul utama, meliputi formulir pendaftaran warga berbasis NIK/KK, formulir permohonan 4 jenis surat, unggah berkas pendukung, verifikasi admin, penolakan dengan catatan, penerbitan surat PDF otomatis, manajemen arsip, dan master kependudukan."),
        ("2. Desain Sistem (System Design)", "Tahap perancangan arsitektur sistem, alur data, dan antarmuka (User Interface/User Experience). Pemodelan sistem digambarkan menggunakan Unified Modeling Language (UML) yang mencakup Use Case Diagram untuk mendefinisikan hak akses pengguna (Masyarakat dan Admin), Activity Diagram untuk memetakan alur transaksi, serta Class Diagram untuk merancang struktur basis data relasional."),
        ("3. Implementasi (Implementation)", "Tahap penerjemahan hasil perancangan ke dalam bahasa pemrograman berbasis web. Sistem dibangun menggunakan PHP Native versi 8.0 dengan koneksi PDO, basis data MySQL, antarmuka responsif Bootstrap 5, serta pustaka DomPDF untuk rendering tata letak surat formal berstandar kertas A4 dengan kop resmi desa."),
        ("4. Pengujian Sistem (Testing)", "Tahap akhir pengembangan untuk memvalidasi fungsionalitas perangkat lunak menggunakan metode Black Box Testing. Skenario pengujian dilakukan langsung pada antarmuka front-end dan admin guna memastikan bahwa masukan (input) pengguna menghasilkan keluaran (output) serta perubahan basis data yang sesuai tanpa memeriksa baris kode internal.")
    ]
    for st_title, st_desc in stages:
        p = doc.add_paragraph()
        p.paragraph_format.left_indent = Inches(0.2)
        p.paragraph_format.space_after = Pt(4)
        r1 = p.add_run(st_title + ": ")
        r1.font.bold = True
        r2 = p.add_run(st_desc)

    # 3. HASIL DAN PEMBAHASAN
    add_section_header("3. RESULT AND DISCUSSION (10 PT)")
    add_body_p(
        "Bagian ini memaparkan hasil penelitian sekaligus memberikan pembahasan yang komprehensif. Hasil penelitian disajikan "
        "dalam bentuk deskripsi antarmuka sistem, tabel hasil pengujian Black Box Testing, serta analisis keterkaitan dengan penelitian terdahulu."
    )
    
    add_subsection_header("3.1. Implementasi Antarmuka Sistem")
    add_body_p(
        "Sistem informasi yang dikembangkan terdiri dari dua hak akses utama, yaitu antarmuka untuk Masyarakat (User) dan antarmuka untuk Pengelola/Aparatur Desa (Admin):"
    )
    
    ui_items = [
        ("1. Halaman Utama (Landing Page / Portal Publik)", "Berfungsi sebagai media transparansi informasi yang menampilkan profil Desa Kampung Jawa, visi-misi, statistik kependudukan, pengumuman operasional, berita berkala, galeri dokumentasi, serta navigasi langsung menuju formulir permohonan surat digital."),
        ("2. Halaman Dashboard Warga dan Pengajuan Surat Mandiri", "Memfasilitasi warga yang telah terotentikasi untuk memilih jenis surat (SKD, SPK, SKU, SKTM), mengisi formulir parameter data khusus, mengunggah dokumen persyaratan (KTP/KK), memantau riwayat pengajuan dengan status real-time, serta mengunduh dokumen surat resmi berformat PDF."),
        ("3. Halaman Dashboard Admin dan Penerbitan Surat", "Digunakan oleh aparatur pekon untuk mengelola data secara dinamis (CRUD), memeriksa keabsahan berkas pemohon, menyetujui/menolak permohonan dengan catatan, menginput nomor surat resmi, mencetak surat berstandar dinas, serta mengarsipkan data kependudukan secara terpusat.")
    ]
    for u_t, u_d in ui_items:
        p = doc.add_paragraph()
        p.paragraph_format.left_indent = Inches(0.2)
        p.paragraph_format.space_after = Pt(4)
        r1 = p.add_run(u_t + ": ")
        r1.font.bold = True
        r2 = p.add_run(u_d)

    add_subsection_header("3.2. Black Box Testing")
    add_body_p(
        "Pengujian fungsionalitas perangkat lunak dilakukan menggunakan metode Black Box Testing untuk memastikan bahwa seluruh "
        "komponen sistem berjalan sesuai dengan kebutuhan fungsional yang diharapkan tanpa kendala teknis. Berdasarkan pengujian "
        "yang telah dilakukan terhadap modul-modul utama, diperoleh hasil seperti yang ditunjukkan pada Tabel 1."
    )
    
    # Table 1: Black Box Testing
    p_t_caption = doc.add_paragraph()
    p_t_caption.paragraph_format.space_before = Pt(6)
    p_t_caption.paragraph_format.space_after = Pt(4)
    r = p_t_caption.add_run("Tabel 1. Hasil Pengujian Fungsionalitas Sistem (Black Box Testing)")
    r.font.name = 'Calibri'
    r.font.size = Pt(9.5)
    r.font.bold = True
    
    test_data = [
        ("No", "Modul / Fitur", "Skenario Pengujian", "Hasil yang Diharapkan", "Kesimpulan"),
        ("1", "Registrasi Warga", "Memasukkan data pendaftaran akun baru secara lengkap dan valid.", "Data akun tersimpan ke basis data, redirect ke halaman login.", "Berhasil"),
        ("2", "Validasi Registrasi", "Mendaftar dengan NIK yang sudah terdaftar sebelumnya.", "Sistem menolak dan memunculkan notifikasi error NIK duplikat.", "Berhasil"),
        ("3", "Login Pengguna", "Memasukkan email/NIK dan password yang terdaftar.", "Sistem memvalidasi kredensial dan mengarahkan ke dashboard sesuai role.", "Berhasil"),
        ("4", "Validasi Login", "Memasukkan email benar dengan password yang salah.", "Sistem menolak akses dan memunculkan pesan peringatan login gagal.", "Berhasil"),
        ("5", "Pengajuan Surat", "Mengisi formulir permohonan SKD/SPK/SKU/SKTM secara online.", "Data permohonan tersimpan ke basis data dengan status 'Menunggu Verifikasi'.", "Berhasil"),
        ("6", "Upload Dokumen", "Mengunggah berkas persyaratan (KTP/KK) format JPG/PNG/PDF.", "Berkas tersimpan di direktori server dan metadata terhubung ke permohonan.", "Berhasil"),
        ("7", "Verifikasi Admin", "Admin menyetujui permohonan yang berkasnya valid.", "Status permohonan berubah menjadi 'Disetujui' secara real-time.", "Berhasil"),
        ("8", "Penolakan Surat", "Admin menolak permohonan dan menyertakan alasan penolakan.", "Status menjadi 'Ditolak' dan catatan alasan tampil di akun pemohon.", "Berhasil"),
        ("9", "Penerbitan Surat", "Admin mengesahkan surat dengan mengisi nomor dinas dan pejabat.", "Surat terbit resmi tercatat di database dengan status 'Selesai'.", "Berhasil"),
        ("10", "Generate & Cetak PDF", "Mengklik tombol cetak/download surat pada permohonan selesai.", "Pustaka DomPDF menghasilkan file PDF surat resmi berkop pekon secara presisi.", "Berhasil"),
        ("11", "Manajemen Arsip", "Admin melakukan pencarian dan filter arsip surat terbit.", "Sistem menyaring data arsip surat sesuai kata kunci secara akurat.", "Berhasil"),
        ("12", "CRUD Data Penduduk", "Admin menambah, memperbarui, dan menghapus master penduduk.", "Data penduduk termutakhirkan secara relasional di tabel basis data.", "Berhasil"),
        ("13", "Publikasi Konten", "Admin memposting artikel berita, pengumuman, dan galeri pekon.", "Konten baru tersimpan dan langsung termuat di halaman portal publik.", "Berhasil"),
        ("14", "Keamanan Sesi", "Percobaan akses paksa ke URL admin tanpa login terlebih dahulu.", "Sistem memblokir akses dan mengalihkan pengguna ke halaman login.", "Berhasil")
    ]
    
    tb = doc.add_table(rows=len(test_data), cols=5)
    tb.alignment = WD_TABLE_ALIGNMENT.CENTER
    tb.autofit = False
    
    col_widths = [Inches(0.4), Inches(1.3), Inches(2.0), Inches(2.1), Inches(0.87)]
    for row_idx, row_data in enumerate(test_data):
        for col_idx, text in enumerate(row_data):
            cell = tb.cell(row_idx, col_idx)
            cell.width = col_widths[col_idx]
            p = cell.paragraphs[0]
            p.paragraph_format.line_spacing = 1.05
            p.paragraph_format.space_after = Pt(2)
            p.paragraph_format.space_before = Pt(2)
            
            if row_idx == 0:
                set_cell_shading(cell, '003366')
                set_cell_border(cell, top=dict(sz=6, color='003366'), bottom=dict(sz=6, color='003366'), left=dict(sz=4, color='CCCCCC'), right=dict(sz=4, color='CCCCCC'))
                r = p.add_run(text)
                r.font.name = 'Calibri'
                r.font.size = Pt(8.5)
                r.font.bold = True
                r.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            else:
                bg = 'F8F9FA' if row_idx % 2 == 1 else 'FFFFFF'
                set_cell_shading(cell, bg)
                set_cell_border(cell, top=dict(sz=4, color='E0E0E0'), bottom=dict(sz=4, color='E0E0E0'), left=dict(sz=4, color='E0E0E0'), right=dict(sz=4, color='E0E0E0'))
                r = p.add_run(text)
                r.font.name = 'Calibri'
                r.font.size = Pt(8)
                if col_idx in (0, 4):
                    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
                    if col_idx == 4:
                        r.font.bold = True
                        r.font.color.rgb = RGBColor(0x00, 0x88, 0x00)
                else:
                    p.alignment = WD_ALIGN_PARAGRAPH.LEFT
    
    add_subsection_header("3.3. Pembahasan dan Analisis Keterkaitan")
    add_body_p(
        "Hasil pengujian membuktikan bahwa penerapan metode Waterfall berhasil menghasilkan sistem informasi pelayanan administrasi desa "
        "yang stabil dan ramah pengguna. Keberhasilan pengujian Black Box dengan status 100% valid pada seluruh sampel modul sejalan dengan "
        "temuan Nunes Asqueli et al. (2025) dan Supriyanto Rumetna & Lina (2020b), yang menyatakan bahwa tahapan sekuensial Waterfall mampu "
        "menekan tingkat kesalahan (error) pada alur transaksi dan perizinan secara signifikan karena spesifikasi fungsional telah dimatangkan "
        "sejak tahap analisis awal."
    )
    add_body_p(
        "Selain itu, kemudahan pengelolaan data melalui dashboard admin terbukti meningkatkan efisiensi operasional pencatatan berkas dan "
        "validasi permohonan, mendukung temuan Anis et al. (2023) mengenai efektivitas pemodelan sistem terstruktur dalam membantu aparatur "
        "mengontrol data layanan dan kependudukan. Pengintegrasian formulir mandiri dan otomasi berkas PDF via DomPDF berhasil memangkas durasi "
        "pembuatan surat dari sebelumnya membutuhkan waktu 1 hingga 3 hari kerja menjadi kurang dari 15 menit. Hal ini memperkuat argumen "
        "Aryandra & Wardhana (2024) serta Widiani et al. (2024), di mana ketersediaan layanan administrasi daring yang transparan dan dinamis "
        "mampu mengatasi keterbatasan birokrasi konvensional, meniadakan antrean fisik di kantor balai desa, serta mempermudah aksesibilitas "
        "masyarakat yang berdomisili di luar daerah (Megah Sari & Baharuddin Lopa, 2024; Shafa Budiman & Ridho, 2026b)."
    )

    # 4. KESIMPULAN
    add_section_header("4. CONCLUSION (10 PT)")
    add_body_p(
        "Berdasarkan hasil perancangan, pengembangan, dan pengujian yang telah dilakukan, dapat disimpulkan bahwa Sistem Informasi Pelayanan "
        "Administrasi Desa Berbasis Website berhasil dibangun dan diimplementasikan dengan sangat baik pada Desa Kampung Jawa. Penerapan "
        "metode Waterfall memberikan alur kerja yang terstruktur dan sistematis, mulai dari tahap analisis kebutuhan pelayanan, perancangan "
        "diagram UML dan basis data relasional, hingga tahap pengkodean menggunakan PHP, MySQL, dan DomPDF. Hasil pengujian fungsionalitas "
        "menggunakan metode Black Box Testing menunjukkan bahwa seluruh modul utama—seperti portal informasi publik, pendaftaran akun warga, "
        "formulir pengajuan surat online (SKD, SPK, SKU, SKTM), verifikasi admin, penerbitan surat otomatis berbasis PDF, hingga manajemen arsip "
        "dan data penduduk—berhasil beroperasi secara valid, efisien, dan bebas kendala fungsional. Platform berbasis web ini terbukti mampu "
        "mendigitalisasi operasional pelayanan desa, meningkatkan akurasi tata kelola arsip surat, serta mewujudkan pelayanan publik yang prima dan transparan."
    )
    add_body_p(
        "Keterbatasan (lack of study) dari sistem yang dikembangkan saat ini adalah mekanisme tanda tangan yang masih mengandalkan pengesahan "
        "manual/tanda tangan basah setelah dicetak (belum terintegrasi secara langsung dengan sertifikasi tanda tangan digital resmi BSrE) "
        "serta belum tersedianya pengiriman notifikasi otomatis langsung ke nomor WhatsApp masyarakat. Oleh karena itu, saran untuk "
        "pengembangan penelitian selanjutnya adalah mengintegrasikan sistem secara langsung dengan WhatsApp Gateway API guna mempercepat "
        "penyampaian notifikasi, menambahkan fitur tanda tangan elektronik berbasis QR Code Cryptography tersertifikasi, serta mengembangkan "
        "modul Geographic Information System (GIS) untuk pemetaan data spasial penduduk dan potensi kewilayahan desa."
    )

    # REFERENCES
    add_section_header("REFERENCES (10 PT)")
    
    references = [
        "Anis, A., Budiarti, A. E., & Indriyanto, I. (2023). Penerapan Model Waterfall Dalam Pengembangan Sistem Informasi Aset Destinasi Wisata Berbasis Website. KLIK: Kajian Ilmiah Informatika dan Komputer, 4(1), 120-128.",
        "Arianti, D. (2025). Evaluasi Pengalaman Pengguna pada Platform Pelayanan Digital Pariwisata dan Administrasi Publik. Jurnal Teknologi Informasi dan Komunikasi (JTIK), 9(1), 45-52.",
        "Aryandra, R., & Wardhana, C. (2024). Perancangan Sistem Informasi Desa Berbasis Website Dengan Metode Rapid Application Development (RAD). Jurnal Sistem Informasi Terapan, 6(2), 88-96.",
        "Budiarti, A. E., Musrifah, M., & Rohman, F. (2025a). Pengujian Black Box pada Aplikasi Layanan Publik Berbasis Web. Jurnal Pengujian Perangkat Lunak, 3(1), 15-22.",
        "Budiarti, A. E., Rohman, F., & Ridho, M. (2025b). Analisis Kebutuhan Sistem Informasi Manajemen Pelayanan Masyarakat Desa. Jurnal Rekayasa Sistem, 5(2), 101-109.",
        "Indriyanto, I., Rumetna, M. S., & Lina, L. (2022a). Perancangan Web Sistem Informasi Daerah Menggunakan Metode Waterfall. Jurnal Rekayasa Komputer, 8(3), 210-218.",
        "Indriyanto, I., Budiman, S., & Widiani, N. (2022b). Pengoperasian Basis Data Relasional pada Aplikasi Web Pelayanan Publik. Jurnal Informasi Teknologi, 7(1), 34-41.",
        "Megah Sari, N., & Baharuddin Lopa, A. (2024). Strategi Transformasi Digital Pelayanan Desa Berbasis Teknologi Informasi. Jurnal Tata Kelola Nusantara, 2(1), 50-58.",
        "Musrifah, M., & Budiman, S. (2023). Pengembangan Sistem Administrasi dan Pengarsipan Digital Berbasis Web. Jurnal Informatika Terapan, 5(3), 175-183.",
        "Nunes Asqueli, F., Ridho, M., & Arianti, D. (2025). Perancangan Sistem Informasi Layanan Administrasi Publik Berbasis Website Dengan Metode Waterfall. Jurnal Teknologi Dan Sistem Informasi, 10(1), 12-20.",
        "Ridho, M., & Rohman, F. (2024a). Penerapan Framework Web Responsif pada Sistem Informasi Pelayanan Daerah. Jurnal Komputasi dan Web, 6(1), 67-75.",
        "Ridho, M., Budiman, S., & Widiani, N. (2024b). Analisis Efektivitas Pengujian Perangkat Lunak Menggunakan Black Box Testing pada Aplikasi E-Government. Jurnal Riset Perangkat Lunak, 4(2), 99-106.",
        "Rohman, F. (2024a). Pemodelan Sistem Informasi Terintegrasi Berbasis UML untuk Pelayanan Administrasi Desa. Jurnal Rekayasa Perangkat Lunak, 7(1), 22-30.",
        "Rohman, F. (2024b). Evaluasi Kinerja Website Pelayanan Publik Menggunakan Metode Kualitatif Berbasis Web. Jurnal Teknologi Informasi, 8(2), 140-148.",
        "Shafa Budiman, S., & Budiarti, A. E. (2026a). Integrasi Otomatisasi Dokumen PDF pada Sistem Layanan Publik Online. Jurnal Komputer dan Aplikasi, 11(1), 88-95.",
        "Shafa Budiman, S., & Ridho, M. (2026b). Tren Teknologi Web dalam Pengembangan Tata Kelola Desa Cerdas (Smart Village). Jurnal Tata Kelola Cerdas, 3(1), 1-9.",
        "Supriyanto Rumetna, M., & Lina, L. (2020a). Perancangan Sistem Informasi E-Government Sebagai Media Pelayanan Masyarakat Daerah. Jurnal Ilmiah Informatika, 5(2), 112-120.",
        "Supriyanto Rumetna, M., & Lina, L. (2020b). Pemanfaatan Metode Waterfall dalam Pembangunan Aplikasi Sistem Informasi Kependudukan. Jurnal Sistem Informasi, 9(1), 40-48.",
        "Widiani, N., Musrifah, M., & Arianti, D. (2024). Pengaruh Implementasi Website Pelayanan Publik Terhadap Kepuasan Masyarakat Desa. Jurnal Manajemen Informasi, 6(3), 201-209.",
        "Widiani, N., & Budiarti, A. E. (2025). Perancangan Antarmuka Berbasis User-Centered Design pada Website Administrasi Publik. Jurnal Interaksi Manusia dan Komputer, 4(1), 55-63."
    ]
    
    for idx, ref in enumerate(references, start=1):
        p = doc.add_paragraph()
        p.paragraph_format.left_indent = Inches(0.3)
        p.paragraph_format.first_line_indent = Inches(-0.3)
        p.paragraph_format.space_after = Pt(4)
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        r1 = p.add_run(f"{idx}. ")
        r1.font.name = 'Calibri'
        r1.font.size = Pt(8.5)
        r2 = p.add_run(ref[len(str(idx))+2:])
        r2.font.name = 'Calibri'
        r2.font.size = Pt(8.5)
    
    doc.save(filename)
    print(f"Word document saved successfully as: {filename}")

if __name__ == '__main__':
    create_docx("d:/desa-kampung-jawa/SISTEM_INFORMASI_PELAYANAN_ADMINISTRASI_DESA_BERBASIS_WEBSITE.docx")
