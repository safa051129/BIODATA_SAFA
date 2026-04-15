<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Safa Novitasari | Portfolio Website</title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(125deg, #fef9f0 0%, #fff5ea 100%);
            color: #2d2a24;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* main container card */
        .portfolio-container {
            max-width: 1280px;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 3rem;
            box-shadow: 0 30px 55px rgba(0, 0, 0, 0.12), 0 8px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: all 0.2s;
        }

        /* grid 2 kolom */
        .flexible-grid {
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 0;
        }

        /* SISI KIRI: foto + identitas utama */
        .hero-photo-area {
            background: #ffffff;
            padding: 2.8rem 2rem 2.8rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            border-right: 1px solid rgba(0, 0, 0, 0.04);
        }

        .foto-frame {
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: linear-gradient(145deg, #ffd9c4, #ffb386);
            padding: 5px;
            margin-bottom: 1.6rem;
            transition: 0.25s;
            box-shadow: 0 20px 30px -10px rgba(226, 92, 44, 0.2);
        }

        .foto-bulat {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid white;
            background: #f0e4d8;
        }

        .nama-besar {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #E25C2C, #FF9A6E);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-top: 0.5rem;
        }

        .role-tag {
            background: #ffede5;
            color: #c94f1f;
            display: inline-block;
            padding: 0.4rem 1.3rem;
            border-radius: 60px;
            font-weight: 600;
            font-size: 0.85rem;
            margin: 0.8rem 0 1rem 0;
        }

        .short-bio {
            max-width: 320px;
            color: #5b554b;
            line-height: 1.5;
            margin: 1rem auto;
            font-size: 0.95rem;
        }

        .btn-porto {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: #1e1e1c;
            color: white;
            padding: 0.85rem 2.2rem;
            border-radius: 60px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            margin: 1rem 0 1.5rem;
            border: none;
            cursor: pointer;
        }

        .btn-porto i {
            font-size: 1rem;
        }

        .btn-porto:hover {
            background: #E25C2C;
            transform: translateY(-3px);
            box-shadow: 0 12px 20px -10px rgba(226, 92, 44, 0.5);
        }

        .sosmed-icons {
            display: flex;
            gap: 1.4rem;
            margin-top: 0.5rem;
        }

        .sosmed-icons a {
            color: #a19b91;
            font-size: 1.5rem;
            transition: 0.2s;
        }

        .sosmed-icons a:hover {
            color: #E25C2C;
            transform: translateY(-3px);
        }

        /* SISI KANAN: informasi detail & skill */
        .info-spot {
            background: #fefaf5;
            padding: 2.8rem 2.2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card-info {
            background: white;
            border-radius: 2rem;
            padding: 1.8rem;
            box-shadow: 0 12px 24px -12px rgba(0, 0, 0, 0.08);
        }

        .section-title-custom {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            color: #2d2a24;
        }

        .section-title-custom i {
            color: #E25C2C;
            font-size: 1.3rem;
        }

        .desc-text {
            color: #4e4a43;
            line-height: 1.55;
            margin-bottom: 1.5rem;
        }

        .skill-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 1rem 0 1.6rem;
        }

        .skill-badge {
            background: #f5ede7;
            color: #bd4a1c;
            padding: 0.35rem 1.1rem;
            border-radius: 40px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .sekolah-item {
            background: #fff3ec;
            border-radius: 1.2rem;
            padding: 0.9rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
            margin: 1rem 0 1.2rem;
        }

        .sekolah-item i {
            font-size: 1.8rem;
            color: #E25C2C;
        }

        .contact-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 12px 0;
            font-size: 0.9rem;
        }

        .contact-row i {
            width: 24px;
            color: #E25C2C;
        }

        .copyright-footer {
            margin-top: 1.5rem;
            font-size: 0.7rem;
            text-align: center;
            color: #b7afa2;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding-top: 1rem;
        }

        /* Responsive */
        @media (max-width: 880px) {
            .flexible-grid {
                grid-template-columns: 1fr;
            }
            .hero-photo-area {
                border-right: none;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
                padding: 2rem;
            }
            .foto-frame {
                width: 200px;
                height: 200px;
            }
            .nama-besar {
                font-size: 2rem;
            }
            body {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
<div class="portfolio-container">
    <div class="flexible-grid">
        <!-- KIRI : FOTO + NAMA + KONTAK SOSMED (FOTO KAMU) -->
        <div class="hero-photo-area">
            <div class="foto-frame">
                <!-- ============================================= -->
                <!-- GANTI src DENGAN FOTO ASLI ANDA DI BAWAH INI    -->
                <!-- Contoh: "foto-saya.jpg" atau URL gambar         -->
                <!-- ============================================= -->
                <img class="foto-bulat" 
                     src="https://randomuser.me/api/portraits/women/65.jpg" 
                     alt="Foto Safa Novitasari"
                     onerror="this.src='https://ui-avatars.com/api/?background=E25C2C&color=fff&name=Safa+Novitasari&size=200';">
                <!-- ↑↑↑ GANTI src di atas dengan foto milikmu ↑↑↑ -->
            </div>
            <h1 class="nama-besar">Safa Novitasari</h1>
            <div class="role-tag">
                <i class="fas fa-code"></i> Web Developer | Front-end
            </div>
            <p class="short-bio">
                Menciptakan website yang estetik, fungsional, dan responsif. Berpengalaman dalam proyek kolaborasi dan eksplorasi teknologi modern.
            </p>
            <button id="contactMeBtn" class="btn-porto">
                <i class="fas fa-envelope"></i> Hubungi Saya
            </button>
            <div class="sosmed-icons">
                <a href="#" target="_blank"><i class="fab fa-github"></i></a>
                <a href="#" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <!-- KANAN : SKILL, SEKOLAH, DETAIL -->
        <div class="info-spot">
            <div class="card-info">
                <div class="section-title-custom">
                    <i class="fas fa-user-astronaut"></i>
                    <span>Tentang Saya</span>
                </div>
                <p class="desc-text">
                    Saya Safa Novitasari, siswa dari <strong>SMKN 4 Tasikmalaya</strong> jurusan Rekayasa Perangkat Lunak. 
                    Saya sangat antusias dalam pengembangan web, memiliki ketertarikan besar pada UI/UX dan performa website. 
                    Saat ini saya aktif membangun proyek portofolio dan berkontribusi pada open source kecil.
                </p>

                <div class="section-title-custom">
                    <i class="fas fa-cog"></i>
                    <span>Keahlian Teknis</span>
                </div>
                <div class="skill-wrapper">
                    <span class="skill-badge">HTML5 & CSS3</span>
                    <span class="skill-badge">Tailwind CSS</span>
                    <span class="skill-badge">JavaScript (ES6)</span>
                    <span class="skill-badge">React JS (Dasar)</span>
                    <span class="skill-badge">Laravel 11</span>
                    <span class="skill-badge">Responsive Web</span>
                    <span class="skill-badge">Git & GitHub</span>
                    <span class="skill-badge">Figma</span>
                </div>

                <div class="sekolah-item">
                    <i class="fas fa-school"></i>
                    <div>
                        <strong style="font-size: 1rem;">SMK Negeri 4 Tasikmalaya</strong><br>
                        <span style="font-size: 0.8rem; color: #8b765c;">Rekayasa Perangkat Lunak | 2023 - Sekarang</span>
                        <div style="font-size: 0.75rem; margin-top: 4px;">✔ Aktif dalam pengembangan web & lomba IT</div>
                    </div>
                </div>

                <div class="section-title-custom">
                    <i class="fas fa-address-card"></i>
                    <span>Kontak & Informasi</span>
                </div>
                <div class="contact-row">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Tasikmalaya, Jawa Barat, Indonesia</span>
                </div>
                <div class="contact-row">
                    <i class="fas fa-envelope"></i>
                    <span>safa.novitasari@smkn4-tsm.sch.id</span>
                </div>
                <div class="contact-row">
                    <i class="fas fa-globe"></i>
                    <span>portofolio-safa.my.id</span>
                </div>
            </div>
            <div class="copyright-footer">
                © 2025 Safa Novitasari. All rights reserved. | Dibuat dengan <i class="fas fa-heart" style="color:#E25C2C;"></i> untuk dunia digital
            </div>
        </div>
    </div>
</div>

<!-- popup sederhana untuk tombol kontak -->
<script>
    document.getElementById('contactMeBtn').addEventListener('click', function(e){
        e.preventDefault();
        alert("📧 Email: safa.novitasari@smkn4-tsm.sch.id\n📱 Media sosial: @safanovita (IG)");
    });
</script>
<!-- Catatan: Untuk mengganti foto profil, ubah attribute src pada tag img class="foto-bulat"
     dengan lokasi file gambar Anda (misal "assets/foto-saya.jpg" atau link gambar online)
     Pastikan gambar sudah sesuai. Jika ingin foto lokal, letakkan di folder public dan sesuaikan path -->
</body>
</html>