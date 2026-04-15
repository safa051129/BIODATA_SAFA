<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Portfolio | Safa Novitasari — Laravel & Java Fullstack</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', 'Inter', system-ui, -apple-system, 'Roboto', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            line-height: 1.5;
            scroll-behavior: smooth;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Navigation */
        nav {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(2px);
            box-shadow: 0 1px 3px rgba(0,0,0,0.03), 0 2px 6px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid #eef2ff;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.9rem 2rem;
            max-width: 1280px;
            margin: 0 auto;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo {
            font-weight: 800;
            font-size: 1.6rem;
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #1e293b;
            font-weight: 500;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: #4f46e5;
            transform: translateY(-1px);
        }

        /* Hero / Portfolio header */
        .hero {
            text-align: center;
            padding: 3.2rem 0 1.6rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .hero h1 {
            font-size: 2.7rem;
            font-weight: 700;
            background: linear-gradient(to right, #0f172a, #334155);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
        }

        .hero p {
            font-size: 1.15rem;
            color: #475569;
            margin-top: 0.75rem;
        }

        /* Project section */
        .projects-section {
            padding: 2.5rem 0 4rem 0;
        }

        .section-title {
            font-size: 1.9rem;
            font-weight: 700;
            margin-bottom: 2rem;
            border-left: 6px solid #4f46e5;
            padding-left: 1.2rem;
            letter-spacing: -0.3px;
            color: #0f172a;
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 2rem;
            margin-bottom: 2.5rem;
        }

        .project-card {
            background: #ffffff;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
            transition: all 0.25s ease;
            border: 1px solid #f1f5f9;
        }

        .project-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -12px rgba(79, 70, 229, 0.15);
            border-color: #e0e7ff;
        }

        /* Gaya untuk gambar proyek: background gelap / kode semu */
        .project-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background-color: #0f172a;
            display: block;
            transition: transform 0.4s ease;
        }

        .project-card:hover .project-img {
            transform: scale(1.02);
        }

        /* Tech & konten */
        .project-content {
            padding: 1.6rem;
        }

        .project-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #0f172a;
            letter-spacing: -0.2px;
        }

        .project-tech {
            display: inline-block;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 30px;
            margin-bottom: 0.9rem;
            letter-spacing: 0.2px;
        }

        .project-desc {
            color: #334155;
            font-size: 0.9rem;
            line-height: 1.45;
            margin-bottom: 0.2rem;
        }

        .btn-next {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background-color: #4f46e5;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(79, 70, 229, 0.2);
            border: none;
            cursor: pointer;
        }

        .btn-next:hover {
            background-color: #6366f1;
            transform: translateX(4px);
            box-shadow: 0 6px 14px rgba(79, 70, 229, 0.25);
        }

        /* footer */
        footer {
            background-color: #ffffff;
            border-top: 1px solid #e9eef3;
            text-align: center;
            padding: 1.8rem;
            color: #64748b;
            font-size: 0.85rem;
        }

        .footer-note {
            margin-top: 8px;
            font-size: 0.7rem;
            color: #94a3b8;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .footer-note a {
            text-decoration: none;
            color: #6b7280;
            border-bottom: 1px dotted #cbd5e1;
        }

        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                padding: 0.8rem 1rem;
            }
            .nav-links {
                gap: 1.2rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            .hero h1 {
                font-size: 2rem;
            }
            .project-grid {
                gap: 1.5rem;
            }
            .section-title {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-container">
        <div class="logo">✨ Safa.dev</div>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Skills</a></li>
            <li><a href="#">Experience</a></li>
            <li><a href="#">Projects</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </div>
</nav>

<main>
    <div class="container">
        <div class="hero">
            <h1>📁 Portfolio</h1>
            <p>Menampilkan karya terbaik dari Safa Novitasari — <strong>Laravel · Java · Fullstack</strong></p>
        </div>

        <div class="projects-section">
            <h2 class="section-title">⚡ PROJECT</h2>
            <div class="project-grid">
                <!-- PROJECT 1: Enterprise ERP + REST API - gambar codingan (Java + Laravel) -->
                <div class="project-card">
                    <img class="project-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'%3E%3Crect width='800' height='500' fill='%231e293b'/%3E%3Ctext x='30' y='50' font-family='monospace' font-size='14' fill='%23a5f3fc'%3E%3C/code%3E%3Ctext%3E%3C/text%3E%3Ctext x='30' y='50' font-family='monospace' font-size='13' fill='%238bc34a'%3E%3C?php%3C/text%3E%3Ctext x='30' y='75' font-family='monospace' font-size='13' fill='%23facc15'%3E// Enterprise ERP + REST API%3C/text%3E%3Ctext x='30' y='100' font-family='monospace' font-size='12' fill='%23e2e8f0'%3E@RestController%3C/text%3E%3Ctext x='30' y='125' font-family='monospace' font-size='12' fill='%23cbd5e1'%3Epublic class %3C/text%3E%3Ctext x='160' y='125' font-family='monospace' font-size='12' fill='%2394e9ff'%3EInventoryController%3C/text%3E%3Ctext x='30' y='150' font-family='monospace' font-size='12' fill='%23e2e8f0'%3E@RequestMapping(%22/api/v1%22)%3C/text%3E%3Ctext x='30' y='175' font-family='monospace' font-size='12' fill='%23a78bfa'%3E@Autowired%3C/text%3E%3Ctext x='30' y='200' font-family='monospace' font-size='12' fill='%23fcd34d'%3Eprivate JwtTokenUtil jwtUtil;%3C/text%3E%3Ctext x='30' y='230' font-family='monospace' font-size='12' fill='%2379c2ff'%3E@GetMapping(%22/products%22)%3C/text%3E%3Ctext x='30' y='255' font-family='monospace' font-size='12' fill='%23c4b5fd'%3Epublic ResponseEntity%26lt;List%26gt; getAll() %7B%3C/text%3E%3Ctext x='50' y='278' font-family='monospace' font-size='12' fill='%2390e0b0'%3Ereturn ok(productService.findAll());%3C/text%3E%3Ctext x='30' y='300' font-family='monospace' font-size='12' fill='%23c4b5fd'%3E%7D%3C/text%3E%3Ctext x='30' y='330' font-family='monospace' font-size='12' fill='%2379c2ff'%3E// Livewire Blade Component%3C/text%3E%3Ctext x='30' y='355' font-family='monospace' font-size='12' fill='%23facc15'%3Eclass Dashboard extends Component%3C/text%3E%3Ctext x='30' y='380' font-family='monospace' font-size='12' fill='%23a5f3fc'%3Epublic function mount() %7B...%7D%3C/text%3E%3Ctext x='30' y='410' font-family='monospace' font-size='12' fill='%2379c2ff'%3E%3C?-- JWT microservice ready --%3E%3C/text%3E%3C/svg%3E"
                         alt="Kode Java Spring Boot & Laravel Blade untuk ERP hybrid"
                         style="background: #0b1120; object-fit: cover;">
                    <div class="project-content">
                        <h3 class="project-title">Enterprise ERP + REST API</h3>
                        <span class="project-tech">Laravel · Java (Spring Boot) · MySQL · JWT</span>
                        <p class="project-desc">Sistem manajemen bisnis hybrid: backend Java Spring Boot dengan REST API skalabel, frontend Laravel Blade & Livewire. Mendukung otentikasi multi-role, laporan realtime, dan integrasi microservice. Proyek unggulan untuk otomatisasi inventaris & keuangan.</p>
                    </div>
                </div>

                <!-- PROJECT 2 : Aplikasi Kasir - gambar hasil codingan kasir modern (tampilan UI Point of Sale) 
                     Diganti dengan visual yang merepresentasikan hasil aplikasi kasir: tampilan transaksi, produk, cetak struk -->
                <div class="project-card">
                    <img class="project-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'%3E%3Crect width='800' height='500' fill='%231e293b'/%3E%3Crect x='20' y='20' width='760' height='460' rx='16' fill='%230f172a' stroke='%23334155' stroke-width='1.5'/%3E%3Crect x='40' y='40' width='280' height='180' rx='12' fill='%231e2a3a'/%3E%3Ctext x='65' y='70' font-family='Arial' font-weight='bold' font-size='15' fill='%23facc15'%3E🛒 KASIR PRO%3C/text%3E%3Ctext x='65' y='100' font-family='monospace' font-size='12' fill='%2394a3b8'%3EItem: Kopi Susu%3C/text%3E%3Ctext x='65' y='125' font-family='monospace' font-size='12' fill='%2394a3b8'%3EQty: 2   Rp18.000%3C/text%3E%3Ctext x='65' y='150' font-family='monospace' font-size='12' fill='%2394a3b8'%3ETotal: Rp36.000%3C/text%3E%3Cline x1='60' y1='165' x2='300' y2='165' stroke='%23334155' stroke-width='1'/%3E%3Ctext x='65' y='190' font-family='monospace' font-size='13' fill='%23a5f3fc' font-weight='bold'%3ESubtotal: Rp36k%3C/text%3E%3Crect x='340' y='40' width='400' height='200' rx='12' fill='%231e293b' stroke='%233b4b6e'/%3E%3Ctext x='365' y='70' font-family='Arial' font-size='14' fill='%238bc34a'%3EDashboard Penjualan%3C/text%3E%3Crect x='360' y='90' width='150' height='45' rx='8' fill='%233b425b'/%3E%3Ctext x='380' y='118' font-family='monospace' font-size='12' fill='%23e2e8f0'%3ETransaksi: 124%3C/text%3E%3Crect x='530' y='90' width='150' height='45' rx='8' fill='%233b425b'/%3E%3Ctext x='550' y='118' font-family='monospace' font-size='12' fill='%23e2e8f0'%3EPendapatan: %3C/text%3E%3Ctext x='660' y='118' font-family='monospace' font-size='12' fill='%23facc15'%3ERp4.2jt%3C/text%3E%3Ctext x='365' y='170' font-family='monospace' font-size='12' fill='%2379c2ff'%3E📊 Cetak Struk %26 Laporan%3C/text%3E%3Ctext x='365' y='200' font-family='monospace' font-size='11' fill='%2390a0c0'%3EProduk: 45 | Stok aman ✅%3C/text%3E%3Crect x='40' y='240' width='700' height='180' rx='12' fill='%23101b2b'/%3E%3Ctext x='70' y='275' font-family='monospace' font-size='14' fill='%23facc15'%3E> Daftar Transaksi Terbaru %3C/text%3E%3Ctext x='70' y='305' font-family='monospace' font-size='12' fill='%23cbd5e1'%3E14:20 - #INV001  Rp 124.000 (Lunas)%3C/text%3E%3Ctext x='70' y='330' font-family='monospace' font-size='12' fill='%23cbd5e1'%3E13:55 - #INV002  Rp 89.500  (Lunas)%3C/text%3E%3Ctext x='70' y='355' font-family='monospace' font-size='12' fill='%23cbd5e1'%3E13:10 - #INV003  Rp 210.000 (Lunas)%3C/text%3E%3Ctext x='70' y='380' font-family='monospace' font-size='12' fill='%2390e0b0'%3E✅ Struk cetak otomatis (Thermal)%3C/text%3E%3C/svg%3E"
                         alt="Hasil codingan Aplikasi Kasir modern dengan fitur transaksi, laporan, cetak struk"
                         style="background: #0b1120; object-fit: cover;">
                    <div class="project-content">
                        <h3 class="project-title">Aplikasi Kasir</h3>
                        <span class="project-tech">PHP, CSS, JavaScript, MySQL</span>
                        <p class="project-desc">Sistem Point of Sale berbasis web dengan manajemen produk, transaksi, laporan keuangan, dan antarmuka responsif. Memiliki fitur cetak struk & dashboard analitik penjualan.</p>
                    </div>
                </div>

                <!-- PROJECT 3 : Sistem Inventory - gambar codingan hasil inventory (stok & monitoring) -->
                <div class="project-card">
                    <img class="project-img" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 800 500'%3E%3Crect width='800' height='500' fill='%231e293b'/%3E%3Crect x='20' y='20' width='760' height='460' rx='12' fill='%230f172a' stroke='%232d3a4e'/%3E%3Ctext x='50' y='60' font-family='monospace' font-size='17' fill='%238bc34a' font-weight='bold'%3E📦 SISTEM INVENTORY v2.0%3C/text%3E%3Crect x='50' y='85' width='320' height='130' rx='10' fill='%231a2538'/%3E%3Ctext x='75' y='115' font-family='monospace' font-size='13' fill='%23facc15'%3ESTOCK TERKINI:%3C/text%3E%3Ctext x='75' y='145' font-family='monospace' font-size='12' fill='%23a5f3fc'%3EBarang A : 450 unit%3C/text%3E%3Ctext x='75' y='170' font-family='monospace' font-size='12' fill='%23a5f3fc'%3EBarang B : 23 unit (minimal 30!)%3C/text%3E%3Ctext x='75' y='195' font-family='monospace' font-size='11' fill='%23ef4444'%3E⚠️ Notifikasi stok minimum aktif%3C/text%3E%3Crect x='410' y='85' width='320' height='130' rx='10' fill='%231a2538'/%3E%3Ctext x='435' y='115' font-family='monospace' font-size='13' fill='%23facc15'%3EGRAFIS OUT-IN (30 hari)%3C/text%3E%3Crect x='440' y='130' width='260' height='20' fill='%233b82f6' rx='4'/%3E%3Crect x='440' y='160' width='190' height='20' fill='%23f97316' rx='4'/%3E%3Ctext x='450' y='145' font-family='monospace' font-size='11' fill='%23fff'%3EMasuk: 1.240%3C/text%3E%3Ctext x='450' y='175' font-family='monospace' font-size='11' fill='%23fff'%3E Keluar: 892%3C/text%3E%3Crect x='50' y='235' width='680' height='90' rx='10' fill='%231a2538'/%3E%3Ctext x='80' y='265' font-family='monospace' font-size='13' fill='%2379c2ff'%3E📎 Ekspor Data & Realtime Tracking%3C/text%3E%3Ctext x='80' y='295' font-family='monospace' font-size='12' fill='%2394a3b8'%3ESupplier: PT Maju Jaya | Last restock: 02/04/2026%3C/text%3E%3Crect x='50' y='345' width='680' height='110' rx='10' fill='%23132030'/%3E%3Ctext x='80' y='375' font-family='monospace' font-size='13' fill='%23facc15'%3ECode Implementation (Tailwind + PHP)%3C/text%3E%3Ctext x='80' y='400' font-family='monospace' font-size='11' fill='%23cbd5e1'%3Eclass InventoryController extends Controller %7B %3C/text%3E%3Ctext x='100' y='420' font-family='monospace' font-size='11' fill='%2390e0b0'%3Epublic function exportStockReport() %7B return Excel::download(...); %7D%3C/text%3E%3Ctext x='80' y='440' font-family='monospace' font-size='11' fill='%2379c2ff'%3E%7D %3C/text%3E%3C/svg%3E"
                         alt="Tampilan hasil coding sistem inventory realtime, grafik stok, notifikasi minimum"
                         style="background: #0b1120; object-fit: cover;">
                    <div class="project-content">
                        <h3 class="project-title">Sistem Inventory</h3>
                        <span class="project-tech">PHP, MySQL, Tailwind CSS</span>
                        <p class="project-desc">Aplikasi pencatatan stok barang, supplier, dan tracking keluar masuk barang dengan fitur grafik dan laporan realtime. Mendukung ekspor data dan notifikasi stok minimum.</p>
                    </div>
                </div>
            </div>

            <!-- Next + Contact (tanpa merubah tata letak asli) -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-top: 1rem;">
                <div class="contact-info" style="font-size: 0.85rem; background: #f1f5f9; padding: 0.5rem 1rem; border-radius: 60px;">
                    📧 <strong>SafaNovitasari2009@gmail.com</strong> &nbsp;|&nbsp; 📞 +62 (0)21 1234 5678
                </div>
                <a href="#" class="btn-next">Next →</a>
            </div>
        </div>
    </div>
</main>

<footer>
    © 2024 Safa Novitasari — All rights reserved. Built with Laravel spirit & Java power.
    <div class="footer-note">
        <span>🔷 Activate Windows</span>
        <span>⚙️ <a href="#">Go to Settings to activate Windows</a></span>
        <span>🕒 7:44 AM · 4/15/2026</span>
    </div>
</footer>

</body>
</html>