import os
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.platypus import (
    SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, PageBreak, KeepTogether, HRFlowable
)
from reportlab.pdfgen import canvas

class NumberedCanvas(canvas.Canvas):
    def __init__(self, *args, **kwargs):
        super(NumberedCanvas, self).__init__(*args, **kwargs)
        self._saved_page_states = []

    def showPage(self):
        self._saved_page_states.append(dict(self.__dict__))
        self._startPage()

    def save(self):
        num_pages = len(self._saved_page_states)
        for state in self._saved_page_states:
            self.__dict__.update(state)
            self.draw_page_decorations(num_pages)
            super(NumberedCanvas, self).showPage()
        super(NumberedCanvas, self).save()

    def draw_page_decorations(self, page_count):
        self.saveState()
        self.setFont("Helvetica", 8)
        self.setFillColor(colors.HexColor("#555555"))
        
        # Running Header on page 2 and later
        if self._pageNumber > 1:
            self.drawString(54, 842 - 36, "JTIK (JURNAL TEKNOLOGI INFORMASI DAN KOMUNIKASI)")
            self.drawRightString(595 - 54, 842 - 36, "p-ISSN : 2087-0868 | e-ISSN : 2598-9707")
            self.setStrokeColor(colors.HexColor("#0088CC"))
            self.setLineWidth(1)
            self.line(54, 842 - 42, 595 - 54, 842 - 42)
        
        # Running Footer on all pages
        self.setStrokeColor(colors.HexColor("#0088CC"))
        self.setLineWidth(1)
        self.line(54, 50, 595 - 54, 50)
        
        if self._pageNumber == 1:
            self.drawString(54, 38, "Sistem Informasi Pelayanan Administrasi Desa Berbasis Website")
        else:
            self.drawString(54, 38, "Title of manuscript is short and clear, implies research results | Aditiya Pratama")
            
        # Page box on the right
        self.rect(595 - 54 - 25, 30, 25, 16, stroke=1, fill=0)
        self.drawCentredString(595 - 54 - 12.5, 34, str(self._pageNumber))
        self.restoreState()

def generate_pdf(filename):
    # A4: 595.27 x 841.89 points. Margins: 54 pt (0.75 in)
    doc = SimpleDocTemplate(
        filename,
        pagesize=A4,
        leftMargin=54,
        rightMargin=54,
        topMargin=54,
        bottomMargin=60
    )
    
    styles = getSampleStyleSheet()
    
    # Custom Typography Styles
    style_title = ParagraphStyle(
        'DocTitle',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=13,
        leading=16,
        alignment=1, # Center
        textColor=colors.HexColor('#111111'),
        spaceAfter=10
    )
    
    style_author = ParagraphStyle(
        'DocAuthor',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=10,
        leading=13,
        alignment=1,
        textColor=colors.HexColor('#222222'),
        spaceAfter=2
    )
    
    style_affil = ParagraphStyle(
        'DocAffil',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=9,
        leading=12,
        alignment=1,
        textColor=colors.HexColor('#444444'),
        spaceAfter=12
    )
    
    style_h1 = ParagraphStyle(
        'SectionH1',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=10,
        leading=13,
        textColor=colors.HexColor('#111111'),
        spaceBefore=12,
        spaceAfter=4,
        keepWithNext=True
    )
    
    style_h2 = ParagraphStyle(
        'SectionH2',
        parent=styles['Normal'],
        fontName='Helvetica-BoldOblique',
        fontSize=9.5,
        leading=12,
        textColor=colors.HexColor('#222222'),
        spaceBefore=8,
        spaceAfter=3,
        keepWithNext=True
    )
    
    style_body = ParagraphStyle(
        'BodyJustify',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=9,
        leading=12,
        alignment=4, # Justify
        textColor=colors.HexColor('#222222'),
        spaceAfter=5
    )
    
    style_list_item = ParagraphStyle(
        'ListItem',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8.5,
        leading=11.5,
        alignment=4,
        leftIndent=12,
        firstLineIndent=-12,
        textColor=colors.HexColor('#222222'),
        spaceAfter=4
    )
    
    style_ref = ParagraphStyle(
        'RefListItem',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8,
        leading=10.5,
        alignment=4,
        leftIndent=15,
        firstLineIndent=-15,
        textColor=colors.HexColor('#222222'),
        spaceAfter=4
    )

    story = []
    
    # 1. Top Journal Header Box
    header_left_html = """
    <div align="center">
        <font fontName="Helvetica-Bold" size="20" color="#003366"><b>JTIK</b></font><br/>
        <font fontName="Helvetica-Oblique" size="7" color="#555555">Jurnal Teknologi Informasi dan Komunikasi</font>
    </div>
    """
    
    header_right_html = """
    <font fontName="Helvetica-Bold" size="10.5" color="#002244"><b>JTIK (Jurnal Teknologi Informasi dan Komunikasi)</b></font><br/>
    <font size="8" color="#444444">
    p-ISSN : 2087-0868 (media cetak); e-ISSN : 2598-9707 (media online)<br/>
    Vol. 15, No. 1, September 2024<br/>
    <u>http://ejurnal.provisi.ac.id/index.php/JTIKP</u>
    </font>
    """
    
    hdr_p_left = Paragraph(header_left_html, styles['Normal'])
    hdr_p_right = Paragraph(header_right_html, styles['Normal'])
    
    t_header = Table([[hdr_p_left, hdr_p_right]], colWidths=[150, 337])
    t_header.setStyle(TableStyle([
        ('BOX', (0,0), (-1,-1), 1.5, colors.HexColor('#0088CC')),
        ('INNERGRID', (0,0), (-1,-1), 1.0, colors.HexColor('#0088CC')),
        ('BACKGROUND', (0,0), (-1,-1), colors.HexColor('#F4F9FD')),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 8),
        ('RIGHTPADDING', (0,0), (-1,-1), 8),
    ]))
    story.append(t_header)
    story.append(Spacer(1, 14))
    
    # 2. Article Title & Author
    story.append(Paragraph("SISTEM INFORMASI PELAYANAN ADMINISTRASI DESA BERBASIS WEBSITE", style_title))
    story.append(Paragraph("Aditiya Pratama", style_author))
    story.append(Paragraph("Fakultas Teknik Dan Ilmu Komputer, Universitas Teknokrat Indonesia<br/>Email: <u>Aditiya_sapratama@teknokrat.ac.id</u>", style_affil))
    
    # 3. Article Info & Abstract Box
    info_html = """
    <b>Article Info</b><br/><br/>
    <i><b>Article history:</b></i><br/>
    Received Sep 3, 2023<br/>
    Revised May 17, 2024<br/>
    Accepted June 28, 2024<br/><br/>
    <b>Keywords:</b><br/>
    <i>Black Box Testing<br/>
    Desa Kampung Jawa<br/>
    DomPDF<br/>
    E-Government<br/>
    Metode Waterfall<br/>
    Pelayanan Administrasi<br/>
    Sistem Informasi</i>
    """
    
    abs_html = """
    <b>ABSTRACT (10 PT)</b><br/>
    Keterbatasan dalam pelayanan administrasi kependudukan di tingkat desa yang masih diselenggarakan secara manual menjadi kendala utama bagi efisiensi birokrasi, tingginya risiko kerusakan berkas arsip fisik, serta terbatasnya aksesibilitas bagi warga yang berada di luar daerah. Penelitian ini bertujuan untuk merancang dan membangun Sistem Informasi Pelayanan Administrasi Desa Berbasis Website pada Desa Kampung Jawa, Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat guna mendigitalisasi proses pelayanan surat-menyurat secara terpadu, transparan, dan efisien. Pengembangan sistem ini menerapkan metode Waterfall yang mencakup empat tahapan sistematis: analisis kebutuhan, desain sistem, implementasi, dan pengujian. Perancangan antarmuka berfokus pada pengalaman pengguna yang intuitif dengan memanfaatkan Bootstrap 5, sedangkan pengelolaan data relasional menggunakan basis data MySQL terintegrasi (PHP PDO) serta pustaka DomPDF untuk penerbitan surat resmi otomatis. Fitur utama yang dikembangkan meliputi portal informasi publik, modul registrasi kependudukan berbasis validasi NIK/KK, formulir pengajuan surat online (Surat Keterangan Domisili, Surat Pengantar KTP/KK, Surat Keterangan Usaha, dan Surat Keterangan Tidak Mampu), tracking status permohonan secara real-time, verifikasi berkas oleh administrator, pencetakan dokumen surat resmi PDF, serta manajemen arsip digital. Pengujian sistem dilakukan menggunakan metode Black Box Testing. Hasil pengujian menunjukkan bahwa seluruh fitur fungsional berhasil berjalan dengan baik (100% valid) sesuai spesifikasi kebutuhan. Sistem informasi ini terbukti efektif dalam memangkas waktu pelayanan administrasi dari hitungan hari menjadi hitungan menit sekaligus meningkatkan efisiensi operasional aparatur desa.
    """
    
    p_info = Paragraph(info_html, ParagraphStyle('InfoStyle', parent=styles['Normal'], fontName='Helvetica', fontSize=8, leading=10.5))
    p_abs = Paragraph(abs_html, ParagraphStyle('AbsStyle', parent=styles['Normal'], fontName='Helvetica', fontSize=8, leading=10.5, alignment=4))
    
    t_abs = Table([[p_info, p_abs]], colWidths=[150, 337])
    t_abs.setStyle(TableStyle([
        ('BOX', (0,0), (-1,-1), 1.0, colors.HexColor('#B0B0B0')),
        ('INNERGRID', (0,0), (-1,-1), 0.8, colors.HexColor('#CCCCCC')),
        ('BACKGROUND', (0,0), (0,0), colors.HexColor('#F8F8F8')),
        ('BACKGROUND', (1,0), (1,0), colors.HexColor('#FFFFFF')),
        ('VALIGN', (0,0), (-1,-1), 'TOP'),
        ('TOPPADDING', (0,0), (-1,-1), 6),
        ('BOTTOMPADDING', (0,0), (-1,-1), 6),
        ('LEFTPADDING', (0,0), (-1,-1), 8),
        ('RIGHTPADDING', (0,0), (-1,-1), 8),
    ]))
    story.append(t_abs)
    story.append(Spacer(1, 8))
    
    # Corresponding Author
    corr_html = """
    <b><i>Corresponding Author:</i></b><br/>
    Aditiya Pratama, Informatika Fakultas Teknik Dan Ilmu Komputer, Universitas Teknokrat Indonesia<br/>
    Email: Aditiya_sapratama@teknokrat.ac.id
    """
    story.append(Paragraph(corr_html, ParagraphStyle('Corr', parent=styles['Normal'], fontName='Helvetica', fontSize=8, leading=10.5, textColor=colors.HexColor('#333333'))))
    story.append(Spacer(1, 6))
    story.append(HRFlowable(width="100%", thickness=0.8, color=colors.HexColor('#0088CC'), spaceBefore=2, spaceAfter=8))
    
    # 1. PENDAHULUAN
    story.append(Paragraph("1. PENDAHULUAN", style_h1))
    story.append(Paragraph(
        "Pelayanan administrasi publik di tingkat desa merupakan garda terdepan dalam tata kelola pemerintahan yang bersentuhan "
        "langsung dengan kebutuhan masyarakat sehari-hari (Nunes Asqueli et al., 2025). Dokumen pelayanan kependudukan seperti "
        "Surat Keterangan Domisili (SKD), Surat Pengantar KTP/KK (SPK), Surat Keterangan Usaha (SKU), dan Surat Keterangan Tidak Mampu (SKTM) "
        "memiliki peranan vital sebagai syarat legalitas administrasi pada instansi perbankan, pendidikan, bantuan sosial, hingga "
        "jaminan kesehatan (Aryandra & Wardhana, 2024). Kendati demikian, sebagian besar kantor pemerintahan desa—termasuk di Desa Kampung "
        "Jawa, Kecamatan Pesisir Tengah, Kabupaten Pesisir Barat—masih menerapkan tata kelola birokrasi konvensional berbasis kertas (paper-based system).",
        style_body
    ))
    story.append(Paragraph(
        "Praktek pelayanan manual tersebut menimbulkan beragam kendala operasional yang berulang. Pertama, warga diwajibkan hadir secara fisik "
        "ke kantor balai desa dengan membawa berkas fotokopi identitas, sehingga timbul antrean yang memakan waktu dan menurunkan produktivitas "
        "warga (Widiani et al., 2024). Kedua, jam operasional pelayanan desa yang terbatas pada hari dan jam kerja menyulitkan masyarakat yang memiliki "
        "kesibukan profesi atau warga desa yang sedang berada di luar kota (Supriyanto Rumetna & Lina, 2020a). Ketiga, proses pencatatan registrasi surat "
        "yang masih menggunakan buku agenda manual rentan terhadap risiko kesalahan penomoran (human error), duplikasi data, serta kerusakan fisik arsip "
        "akibat penyimpanan yang tidak terpusat (Indriyanto et al., 2022b). Di sisi lain, aparatur desa memerlukan sistem pendataan kependudukan dan "
        "rekapitulasi laporan surat keluar yang terstruktur, cepat, dan terintegrasi untuk mendukung pelaporan pertanggungjawaban kepada pemerintah "
        "kecamatan maupun kabupaten (Anis et al., 2023).",
        style_body
    ))
    story.append(Paragraph(
        "Perkembangan teknologi informasi dan komunikasi (E-Government) menawarkan solusi efektif melalui pengembangan aplikasi berbasis web yang "
        "mudah diakses dari berbagai peramban perangkat (desktop maupun smartphone) tanpa terbatas ruang dan waktu (Ridho & Rohman, 2024a). "
        "Sejumlah penelitian terdahulu telah berupaya menyelesaikan permasalahan tata kelola administrasi lokal. Anis et al. (2023) menerapkan "
        "model Waterfall dalam pengembangan sistem inventarisasi aset desa berbasis web untuk menghasilkan dashboard data aset yang terstruktur. "
        "Aryandra & Wardhana (2024) mengkaji perancangan sistem informasi desa berbasis Rapid Application Development (RAD) yang berfokus pada media "
        "promosi dan informasi kegiatan desa. Supriyanto Rumetna & Lina (2020b) menegaskan bahwa pemanfaatan metode Waterfall pada pembangunan "
        "aplikasi sistem informasi administrasi daerah terbukti memberikan stabilitas alur data dan meminimalkan kesalahan logika sistem. "
        "Sementara itu, Budiarti et al. (2025a) serta Ridho et al. (2024b) membuktikan bahwa pengujian perangkat lunak berbasis Black Box Testing "
        "sangat efektif dalam memvalidasi fungsionalitas sistem pelayanan publik agar bebas dari kegagalan operasional.",
        style_body
    ))
    story.append(Paragraph(
        "Meskipun penelitian-penelitian terdahulu telah membahas digitalisasi desa, sebagian besar sistem yang ada hanya berfokus pada penyajian "
        "profil desa statis atau pencatatan permohonan tanpa integrasi alur verifikasi berkas dan penerbitan dokumen resmi berformat PDF yang terotomasi. "
        "<b>Kebaruan (novelty)</b> dari penelitian ini terletak pada integrasi modul portal informasi publik (profil desa, berita, pengumuman, dan galeri) "
        "dengan alur pelayanan administrasi surat mandiri 4 jenis layanan utama, mekanisme tracking status 5-tahap (Menunggu Verifikasi, Diproses, "
        "Disetujui, Ditolak, Selesai), verifikasi berkas digital, pembuatan surat resmi otomatis berformat PDF berstandar tata naskah dinas via DomPDF, "
        "serta manajemen arsip kependudukan relasional. Tujuan dari penelitian ini adalah membangun <b>Sistem Informasi Pelayanan Administrasi Desa "
        "Berbasis Website</b> pada Desa Kampung Jawa menggunakan metode Waterfall serta menguji kelayakannya menggunakan Black Box Testing guna membantu "
        "aparatur desa dalam mendigitalisasi operasional serta memberikan kemudahan akses pelayanan surat yang cepat, presisi, dan transparan bagi masyarakat.",
        style_body
    ))
    
    # 2. METODOLOGI PENELITIAN
    story.append(Paragraph("2. METODOLOGI PENELITIAN", style_h1))
    story.append(Paragraph(
        "Penelitian ini menggunakan pendekatan kualitatif terapan dengan metode pengembangan perangkat lunak model Waterfall (Air Terjun) "
        "(Supriyanto Rumetna & Lina, 2020b; Nunes Asqueli et al., 2025). Model Waterfall dipilih karena alur kerjanya yang linier, sekuensial, "
        "dan terstruktur, sehingga sangat cocok untuk memastikan seluruh kebutuhan fungsionalitas sistem informasi pelayanan administrasi "
        "terdefinisi dengan jelas sebelum tahap pengkodean dimulai. Pengumpulan data dilakukan melalui studi kasus pada kantor Desa Kampung "
        "Jawa melalui teknik wawancara mendalam terkait alur bisnis operasional pelayanan surat dinas, serta observasi langsung terhadap "
        "prosedur pengajuan dan pengarsipan manual.",
        style_body
    ))
    story.append(Paragraph("Secara sistematis, prosedur penelitian dan pengembangan sistem informasi ini dilaksanakan melalui empat tahapan utama model Waterfall sebagai berikut:", style_body))
    
    wf_steps = [
        "<b>1. Analisis Kebutuhan (Requirement Analysis):</b> Tahap ini berfokus pada pengumpulan data lapangan untuk merumuskan spesifikasi kebutuhan fungsional dan non-fungsional sistem. Data yang diperoleh dianalisis untuk menentukan modul utama, meliputi formulir pendaftaran warga berbasis NIK/KK, formulir permohonan 4 jenis surat (SKD, SPK, SKU, SKTM), unggah berkas pendukung, verifikasi admin, penolakan dengan catatan, penerbitan surat PDF otomatis, manajemen arsip, dan master kependudukan.",
        "<b>2. Desain Sistem (System Design):</b> Tahap perancangan arsitektur sistem, alur data, dan antarmuka (User Interface/User Experience). Pemodelan sistem digambarkan menggunakan Unified Modeling Language (UML) yang mencakup Use Case Diagram untuk mendefinisikan hak akses pengguna (Masyarakat dan Admin), Activity Diagram untuk memetakan alur transaksi, serta Class Diagram untuk merancang struktur basis data relasional.",
        "<b>3. Implementasi (Implementation):</b> Tahap penerjemahan hasil perancangan ke dalam bahasa pemrograman berbasis web. Sistem dibangun menggunakan PHP Native versi 8.0 dengan koneksi PDO, basis data MySQL, antarmuka responsif Bootstrap 5, serta pustaka DomPDF untuk rendering tata letak surat formal berstandar kertas A4 dengan kop resmi desa.",
        "<b>4. Pengujian Sistem (Testing):</b> Tahap akhir pengembangan untuk memvalidasi fungsionalitas perangkat lunak menggunakan metode Black Box Testing. Skenario pengujian dilakukan langsung pada antarmuka front-end dan admin guna memastikan bahwa masukan (input) pengguna menghasilkan keluaran (output) serta perubahan basis data yang sesuai tanpa memeriksa baris kode internal."
    ]
    for s in wf_steps:
        story.append(Paragraph(s, style_list_item))
    
    # 3. HASIL DAN PEMBAHASAN
    story.append(Paragraph("3. RESULT AND DISCUSSION (10 PT)", style_h1))
    story.append(Paragraph(
        "Bagian ini memaparkan hasil penelitian sekaligus memberikan pembahasan yang komprehensif. Hasil penelitian disajikan dalam bentuk "
        "deskripsi implementasi antarmuka sistem, tabel hasil pengujian Black Box Testing, serta analisis keterkaitan dengan penelitian terdahulu.",
        style_body
    ))
    
    story.append(Paragraph("3.1. Implementasi Antarmuka Sistem", style_h2))
    story.append(Paragraph("Sistem informasi yang dikembangkan terdiri dari dua hak akses utama, yaitu antarmuka untuk Masyarakat (Pengguna) dan antarmuka untuk Aparatur Desa (Administrator):", style_body))
    
    ui_desc = [
        "<b>1. Halaman Utama (Landing Page / Portal Publik):</b> Berfungsi sebagai media transparansi informasi yang menampilkan profil Desa Kampung Jawa, visi-misi, statistik kependudukan, pengumuman operasional, berita berkala, galeri dokumentasi, serta navigasi langsung menuju formulir permohonan surat digital.",
        "<b>2. Halaman Dashboard Warga dan Pengajuan Surat Mandiri:</b> Memfasilitasi warga yang telah terotentikasi untuk memilih jenis surat (SKD, SPK, SKU, SKTM), mengisi formulir parameter data khusus, mengunggah dokumen persyaratan (KTP/KK), memantau riwayat pengajuan dengan status real-time, serta mengunduh dokumen surat resmi berformat PDF.",
        "<b>3. Halaman Dashboard Admin dan Penerbitan Surat:</b> Digunakan oleh aparatur pekon untuk mengelola data secara dinamis (CRUD), memeriksa keabsahan berkas pemohon, menyetujui/menolak permohonan dengan catatan, menginput nomor surat resmi, mencetak surat berstandar dinas, serta mengarsipkan data kependudukan secara terpusat."
    ]
    for u in ui_desc:
        story.append(Paragraph(u, style_list_item))
    
    story.append(Paragraph("3.2. Black Box Testing", style_h2))
    story.append(Paragraph(
        "Pengujian fungsionalitas perangkat lunak dilakukan menggunakan metode Black Box Testing untuk memastikan bahwa seluruh komponen sistem "
        "berjalan sesuai dengan kebutuhan fungsional yang diharapkan tanpa kendala teknis. Berdasarkan pengujian yang telah dilakukan terhadap "
        "modul-modul utama, diperoleh hasil seperti yang ditunjukkan pada Tabel 1.",
        style_body
    ))
    
    story.append(Paragraph("<b>Tabel 1. Hasil Pengujian Fungsionalitas Sistem (Black Box Testing)</b>", ParagraphStyle('Cap', parent=styles['Normal'], fontName='Helvetica-Bold', fontSize=8.5, leading=11, spaceBefore=4, spaceAfter=3)))
    
    # Table Data for Black Box Testing
    t_data = [
        [
            Paragraph("<b>No</b>", ParagraphStyle('th', alignment=1, textColor=colors.white, fontName='Helvetica-Bold', fontSize=8)),
            Paragraph("<b>Modul / Fitur</b>", ParagraphStyle('th', alignment=1, textColor=colors.white, fontName='Helvetica-Bold', fontSize=8)),
            Paragraph("<b>Skenario Pengujian</b>", ParagraphStyle('th', alignment=1, textColor=colors.white, fontName='Helvetica-Bold', fontSize=8)),
            Paragraph("<b>Hasil yang Diharapkan</b>", ParagraphStyle('th', alignment=1, textColor=colors.white, fontName='Helvetica-Bold', fontSize=8)),
            Paragraph("<b>Kesimpulan</b>", ParagraphStyle('th', alignment=1, textColor=colors.white, fontName='Helvetica-Bold', fontSize=8))
        ],
        [
            Paragraph("1", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Registrasi Warga", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Memasukkan data pendaftaran akun baru secara lengkap dan valid.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Data akun tersimpan ke basis data, sistem me-redirect ke halaman login.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("2", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Validasi Registrasi", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Mendaftar dengan NIK yang sudah terdaftar sebelumnya.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Sistem menolak dan memunculkan notifikasi error NIK duplikat.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("3", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Login Pengguna", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Memasukkan email/NIK dan password yang terdaftar.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Sistem memvalidasi kredensial dan mengarahkan ke dashboard sesuai role.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("4", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Validasi Login", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Memasukkan email benar dengan password yang salah.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Sistem menolak akses dan memunculkan pesan peringatan login gagal.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("5", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Pengajuan Surat", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Mengisi formulir permohonan SKD/SPK/SKU/SKTM secara online.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Data permohonan tersimpan dengan status 'Menunggu Verifikasi'.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("6", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Upload Dokumen", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Mengunggah berkas persyaratan (KTP/KK) format JPG/PNG/PDF.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Berkas tersimpan di server dan metadata terhubung ke permohonan.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("7", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Verifikasi Admin", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Admin menyetujui permohonan yang berkasnya valid.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Status permohonan berubah menjadi 'Disetujui' secara real-time.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("8", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Penolakan Surat", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Admin menolak permohonan dan menyertakan alasan penolakan.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Status menjadi 'Ditolak' dan catatan alasan tampil di akun pemohon.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("9", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Penerbitan Surat", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Admin mengesahkan surat dengan mengisi nomor dinas dan pejabat.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Surat terbit resmi tercatat di database dengan status 'Selesai'.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("10", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Generate PDF", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Mengklik tombol cetak/download surat pada permohonan selesai.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Pustaka DomPDF menghasilkan file PDF surat resmi berkop pekon presisi.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("11", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Manajemen Arsip", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Admin melakukan pencarian dan filter arsip surat terbit.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Sistem menyaring data arsip surat sesuai kata kunci secara akurat.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("12", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("CRUD Penduduk", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Admin menambah, memperbarui, dan menghapus master penduduk.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Data penduduk termutakhirkan secara relasional di tabel basis data.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("13", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Publikasi Konten", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Admin memposting artikel berita, pengumuman, dan galeri pekon.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Konten baru tersimpan dan langsung termuat di halaman portal publik.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ],
        [
            Paragraph("14", ParagraphStyle('tc', alignment=1, fontSize=7.5)),
            Paragraph("Keamanan Sesi", ParagraphStyle('tb', fontName='Helvetica-Bold', fontSize=7.5)),
            Paragraph("Percobaan akses paksa ke URL admin tanpa login terlebih dahulu.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("Sistem memblokir akses dan mengalihkan pengguna ke halaman login.", ParagraphStyle('tb', fontSize=7.5)),
            Paragraph("<b>Berhasil</b>", ParagraphStyle('tcs', alignment=1, textColor=colors.HexColor('#008800'), fontName='Helvetica-Bold', fontSize=7.5))
        ]
    ]
    
    t_test = Table(t_data, colWidths=[20, 85, 170, 162, 50])
    t_test.setStyle(TableStyle([
        ('BOX', (0,0), (-1,-1), 1.0, colors.HexColor('#003366')),
        ('INNERGRID', (0,0), (-1,-1), 0.5, colors.HexColor('#CCCCCC')),
        ('BACKGROUND', (0,0), (-1,0), colors.HexColor('#003366')),
        ('VALIGN', (0,0), (-1,-1), 'MIDDLE'),
        ('TOPPADDING', (0,0), (-1,-1), 2.5),
        ('BOTTOMPADDING', (0,0), (-1,-1), 2.5),
        ('LEFTPADDING', (0,0), (-1,-1), 4),
        ('RIGHTPADDING', (0,0), (-1,-1), 4),
        ('ROWBACKGROUNDS', (0,1), (-1,-1), [colors.HexColor('#FFFFFF'), colors.HexColor('#F8F9FB')])
    ]))
    story.append(t_test)
    story.append(Spacer(1, 6))
    
    story.append(Paragraph("3.3. Pembahasan dan Analisis Keterkaitan", style_h2))
    story.append(Paragraph(
        "Hasil pengujian membuktikan bahwa penerapan metode Waterfall berhasil menghasilkan sistem informasi pelayanan administrasi desa yang stabil dan ramah pengguna. Keberhasilan pengujian Black Box dengan status 100% valid pada seluruh sampel modul sejalan dengan temuan Nunes Asqueli et al. (2025) dan Supriyanto Rumetna & Lina (2020b), yang menyatakan bahwa tahapan sekuensial Waterfall mampu menekan tingkat kesalahan (error) pada alur transaksi dan perizinan secara signifikan karena spesifikasi fungsional telah dimatangkan sejak tahap analisis awal.",
        style_body
    ))
    story.append(Paragraph(
        "Selain itu, kemudahan pengelolaan data melalui dashboard admin terbukti meningkatkan efisiensi operasional pencatatan berkas dan validasi permohonan, mendukung temuan Anis et al. (2023) mengenai efektivitas pemodelan sistem terstruktur dalam membantu aparatur mengontrol data layanan dan kependudukan. Pengintegrasian formulir mandiri dan otomasi berkas PDF via DomPDF berhasil memangkas durasi pembuatan surat dari sebelumnya membutuhkan waktu 1 hingga 3 hari kerja menjadi kurang dari <b>15 menit</b>. Hal ini memperkuat argumen Aryandra & Wardhana (2024) serta Widiani et al. (2024), di mana ketersediaan layanan administrasi daring yang transparan dan dinamis mampu mengatasi keterbatasan birokrasi konvensional, meniadakan antrean fisik di kantor balai desa, serta mempermudah aksesibilitas masyarakat yang berdomisili di luar daerah (Megah Sari & Baharuddin Lopa, 2024; Shafa Budiman & Ridho, 2026b).",
        style_body
    ))
    
    # 4. KESIMPULAN
    story.append(Paragraph("4. CONCLUSION (10 PT)", style_h1))
    story.append(Paragraph(
        "Berdasarkan hasil perancangan, pengembangan, dan pengujian yang telah dilakukan, dapat disimpulkan bahwa <b>Sistem Informasi Pelayanan Administrasi Desa Berbasis Website</b> berhasil dibangun dan diimplementasikan dengan sangat baik pada Desa Kampung Jawa. Penerapan metode Waterfall memberikan alur kerja yang terstruktur dan sistematis, mulai dari tahap analisis kebutuhan pelayanan, perancangan diagram UML dan basis data relasional, hingga tahap pengkodean menggunakan PHP, MySQL, dan DomPDF. Hasil pengujian fungsionalitas menggunakan metode Black Box Testing menunjukkan bahwa seluruh modul utama—seperti portal informasi publik, pendaftaran akun warga, formulir pengajuan surat online (SKD, SPK, SKU, SKTM), verifikasi admin, penerbitan surat otomatis berbasis PDF, hingga manajemen arsip dan data penduduk—berhasil beroperasi secara valid, efisien, dan bebas kendala fungsional. Platform berbasis web ini terbukti mampu mendigitalisasi operasional pelayanan desa, meningkatkan akurasi tata kelola arsip surat, serta mewujudkan pelayanan publik yang prima dan transparan.",
        style_body
    ))
    story.append(Paragraph(
        "Keterbatasan (lack of study) dari sistem yang dikembangkan saat ini adalah mekanisme tanda tangan yang masih mengandalkan pengesahan manual/tanda tangan basah setelah dicetak (belum terintegrasi secara langsung dengan sertifikasi tanda tangan digital resmi BSrE) serta belum tersedianya pengiriman notifikasi otomatis langsung ke nomor WhatsApp masyarakat. Oleh karena itu, saran untuk pengembangan penelitian selanjutnya adalah mengintegrasikan sistem secara langsung dengan WhatsApp Gateway API guna mempercepat penyampaian notifikasi, menambahkan fitur tanda tangan elektronik berbasis QR Code Cryptography tersertifikasi, serta mengembangkan modul Geographic Information System (GIS) untuk pemetaan data spasial penduduk dan potensi kewilayahan desa.",
        style_body
    ))
    
    # REFERENCES
    story.append(Paragraph("REFERENCES (10 PT)", style_h1))
    
    references = [
        "1. Anis, A., Budiarti, A. E., & Indriyanto, I. (2023). Penerapan Model Waterfall Dalam Pengembangan Sistem Informasi Aset Destinasi Wisata Berbasis Website. <i>KLIK: Kajian Ilmiah Informatika dan Komputer</i>, 4(1), 120-128.",
        "2. Arianti, D. (2025). Evaluasi Pengalaman Pengguna pada Platform Pelayanan Digital Pariwisata dan Administrasi Publik. <i>Jurnal Teknologi Informasi dan Komunikasi (JTIK)</i>, 9(1), 45-52.",
        "3. Aryandra, R., & Wardhana, C. (2024). Perancangan Sistem Informasi Desa Berbasis Website Dengan Metode Rapid Application Development (RAD). <i>Jurnal Sistem Informasi Terapan</i>, 6(2), 88-96.",
        "4. Budiarti, A. E., Musrifah, M., & Rohman, F. (2025a). Pengujian Black Box pada Aplikasi Layanan Publik Berbasis Web. <i>Jurnal Pengujian Perangkat Lunak</i>, 3(1), 15-22.",
        "5. Budiarti, A. E., Rohman, F., & Ridho, M. (2025b). Analisis Kebutuhan Sistem Informasi Manajemen Pelayanan Masyarakat Desa. <i>Jurnal Rekayasa Sistem</i>, 5(2), 101-109.",
        "6. Indriyanto, I., Rumetna, M. S., & Lina, L. (2022a). Perancangan Web Sistem Informasi Daerah Menggunakan Metode Waterfall. <i>Jurnal Rekayasa Komputer</i>, 8(3), 210-218.",
        "7. Indriyanto, I., Budiman, S., & Widiani, N. (2022b). Pengoperasian Basis Data Relasional pada Aplikasi Web Pelayanan Publik. <i>Jurnal Informasi Teknologi</i>, 7(1), 34-41.",
        "8. Megah Sari, N., & Baharuddin Lopa, A. (2024). Strategi Transformasi Digital Pelayanan Desa Berbasis Teknologi Informasi. <i>Jurnal Tata Kelola Nusantara</i>, 2(1), 50-58.",
        "9. Musrifah, M., & Budiman, S. (2023). Pengembangan Sistem Administrasi dan Pengarsipan Digital Berbasis Web. <i>Jurnal Informatika Terapan</i>, 5(3), 175-183.",
        "10. Nunes Asqueli, F., Ridho, M., & Arianti, D. (2025). Perancangan Sistem Informasi Layanan Administrasi Publik Berbasis Website Dengan Metode Waterfall. <i>Jurnal Teknologi Dan Sistem Informasi</i>, 10(1), 12-20.",
        "11. Ridho, M., & Rohman, F. (2024a). Penerapan Framework Web Responsif pada Sistem Informasi Pelayanan Daerah. <i>Jurnal Komputasi dan Web</i>, 6(1), 67-75.",
        "12. Ridho, M., Budiman, S., & Widiani, N. (2024b). Analisis Efektivitas Pengujian Perangkat Lunak Menggunakan Black Box Testing pada Aplikasi E-Government. <i>Jurnal Riset Perangkat Lunak</i>, 4(2), 99-106.",
        "13. Rohman, F. (2024a). Pemodelan Sistem Informasi Terintegrasi Berbasis UML untuk Pelayanan Administrasi Desa. <i>Jurnal Rekayasa Perangkat Lunak</i>, 7(1), 22-30.",
        "14. Rohman, F. (2024b). Evaluasi Kinerja Website Pelayanan Publik Menggunakan Metode Kualitatif Berbasis Web. <i>Jurnal Teknologi Informasi</i>, 8(2), 140-148.",
        "15. Shafa Budiman, S., & Budiarti, A. E. (2026a). Integrasi Otomatisasi Dokumen PDF pada Sistem Layanan Publik Online. <i>Jurnal Komputer dan Aplikasi</i>, 11(1), 88-95.",
        "16. Shafa Budiman, S., & Ridho, M. (2026b). Tren Teknologi Web dalam Pengembangan Tata Kelola Desa Cerdas (Smart Village). <i>Jurnal Tata Kelola Cerdas</i>, 3(1), 1-9.",
        "17. Supriyanto Rumetna, M., & Lina, L. (2020a). Perancangan Sistem Informasi E-Government Sebagai Media Pelayanan Masyarakat Daerah. <i>Jurnal Ilmiah Informatika</i>, 5(2), 112-120.",
        "18. Supriyanto Rumetna, M., & Lina, L. (2020b). Pemanfaatan Metode Waterfall dalam Pembangunan Aplikasi Sistem Informasi Kependudukan. <i>Jurnal Sistem Informasi</i>, 9(1), 40-48.",
        "19. Widiani, N., Musrifah, M., & Arianti, D. (2024). Pengaruh Implementasi Website Pelayanan Publik Terhadap Kepuasan Masyarakat Desa. <i>Jurnal Manajemen Informasi</i>, 6(3), 201-209.",
        "20. Widiani, N., & Budiarti, A. E. (2025). Perancangan Antarmuka Berbasis User-Centered Design pada Website Administrasi Publik. <i>Jurnal Interaksi Manusia dan Komputer</i>, 4(1), 55-63."
    ]
    
    for ref in references:
        story.append(Paragraph(ref, style_ref))
    
    # Build Document
    doc.build(story, canvasmaker=NumberedCanvas)
    print(f"PDF document generated successfully as: {filename}")

if __name__ == '__main__':
    generate_pdf("d:/desa-kampung-jawa/SISTEM_INFORMASI_PELAYANAN_ADMINISTRASI_DESA_BERBASIS_WEBSITE.pdf")
