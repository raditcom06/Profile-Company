<?php 
session_start(); 
include "koneksi.php"; 

$query_profil = mysqli_query($koneksi, "SELECT * FROM tb_profile WHERE id=1");
$profil = mysqli_fetch_assoc($query_profil);

// Data Dinamis dengan Fallback Teks yang Lebih Elegan
$judul_web       = $profil['judul'] ?? "Masa Depan Teknologi dalam Genggaman.";
$subjudul_web    = $profil['subjudul'] ?? "Kami mengurasi perangkat terbaik dengan analisis mendalam untuk gaya hidup Anda.";
$wa_web          = $profil['kontak_wa'] ?? "6285777853821";
$about_judul     = $profil['about_judul'] ?? "Filosofi Kami: Teknologi Tanpa Batas.";
$about_deskripsi = $profil['about_deskripsi'] ?? "Di GawaiStore, setiap perangkat bukan sekadar hardware. Kami melakukan pengujian laboratorium yang ketat terhadap performa chipset, daya tahan baterai, dan estetika desain.";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAWAI — Exclusive Tech Curator</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --emerald-deep: #064e3b;
            --emerald-light: #065f46;
            --gold-accent: #fbbf24;
            --gold-muted: #d97706;
            --dark-base: #020617;
            --glass: rgba(255, 255, 255, 0.03);
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--dark-base); 
            color: #f8fafc;
            overflow-x: hidden;
        }

        h1, h2, .navbar-brand { font-family: 'Playfair Display', serif; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--dark-base); }
        ::-webkit-scrollbar-thumb { background: var(--emerald-light); border-radius: 10px; }

        /* Navbar */
        .navbar { 
            background: rgba(2, 6, 23, 0.9); 
            backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(251, 191, 36, 0.1); 
            padding: 20px 0;
        }
        .navbar-brand { font-size: 1.8rem; font-weight: 700; color: var(--gold-accent) !important; letter-spacing: 2px; }

        /* Hero Section */
        .hero-section {
            padding: 200px 0 150px;
            background: radial-gradient(circle at top right, rgba(6, 95, 70, 0.3), transparent),
                        radial-gradient(circle at bottom left, rgba(251, 191, 36, 0.05), transparent);
        }
        .display-hero { 
            font-size: clamp(3rem, 8vw, 5.5rem); 
            line-height: 1.1;
            margin-bottom: 30px;
            background: linear-gradient(to right, #fff, var(--gold-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Premium Components */
        .btn-gold {
            background: linear-gradient(135deg, var(--gold-accent), var(--gold-muted));
            color: #000;
            border: none;
            border-radius: 0px; /* Sharp edges for luxury look */
            padding: 18px 45px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.5s;
        }
        .btn-gold:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(251, 191, 36, 0.3); color: #000; }

        .card-exclusive {
            background: var(--glass);
            border: 1px solid rgba(251, 191, 36, 0.1);
            border-radius: 0;
            padding: 50px 30px;
            transition: 0.5s;
            position: relative;
            overflow: hidden;
        }
        .card-exclusive::before {
            content: ""; position: absolute; top: 0; left: 0; width: 4px; height: 0;
            background: var(--gold-accent); transition: 0.5s;
        }
        .card-exclusive:hover::before { height: 100%; }
        .card-exclusive:hover { background: rgba(255,255,255,0.06); border-color: var(--gold-accent); }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--gold-accent);
            margin-bottom: 25px;
            display: inline-block;
        }

        /* Section Styling */
        .section-title { font-size: 3rem; margin-bottom: 50px; }
        .text-gold { color: var(--gold-accent) !important; }

        /* Accordion Custom */
        .accordion-item { background: var(--glass); border: 1px solid rgba(255,255,255,0.05); margin-bottom: 10px; }
        .accordion-button { background: transparent; color: #fff; font-weight: 600; }
        .accordion-button:not(.collapsed) { background: var(--emerald-deep); color: var(--gold-accent); }

        .footer-premium {
            background: #010409;
            padding: 100px 0 50px;
            border-top: 2px solid var(--emerald-deep);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">GAWAI<span class="text-white">.</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="#home">Collection</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#about">Legacy</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#produk">Curation</a></li>
                    <li class="nav-item ms-lg-4">
                        <a href="https://wa.me/<?php echo $wa_web; ?>" class="btn btn-outline-warning rounded-0 px-4">Private Concierge</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-section text-center">
        <div class="container" data-aos="fade-up">
            <h6 class="text-gold fw-bold mb-4" style="letter-spacing: 5px;">ESTABLISHED 2026</h6>
            <h1 class="display-hero"><?php echo $judul_web; ?></h1>
            <p class="lead text-secondary mb-5 mx-auto" style="max-width: 750px; line-height: 2;">
                <?php echo $subjudul_web; ?>
            </p>
            <div class="d-flex justify-content-center gap-4">
                <a href="#produk" class="btn btn-gold">View Curation</a>
                <a href="#about" class="btn btn-outline-light rounded-0 px-5 d-flex align-items-center">Our Story</a>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-0">
                <div class="col-md-4" data-aos="fade-right">
                    <div class="card-exclusive h-100 border-end-0">
                        <i class="bi bi-shield-check feature-icon"></i>
                        <h4>Unrivaled Quality</h4>
                        <p class="text-secondary">Setiap unit melewati 50 titik inspeksi sebelum sampai ke tangan Anda.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card-exclusive h-100" style="background: var(--emerald-deep);">
                        <i class="bi bi-gem feature-icon text-white"></i>
                        <h4 class="text-white">Pure Luxury</h4>
                        <p class="text-white opacity-75">Hanya material kelas dunia dan teknologi paling mutakhir yang kami tawarkan.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                    <div class="card-exclusive h-100 border-start-0">
                        <i class="bi bi-clock-history feature-icon"></i>
                        <h4>Lifetime Legacy</h4>
                        <p class="text-secondary">Dukungan purna jual eksklusif yang berlaku selamanya untuk setiap kurasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 my-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5" data-aos="zoom-in">
                    <div class="p-4 border border-warning" style="margin-right: 30px;">
                        <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1000&q=80" class="img-fluid" alt="Legacy">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="section-title text-white"><?php echo $about_judul; ?></h2>
                    <p class="fs-5 text-secondary mb-5" style="text-align: justify;"><?php echo $about_deskripsi; ?></p>
                    <div class="row g-4">
                        <div class="col-6">
                            <h2 class="text-gold fw-bold mb-0">150+</h2>
                            <small class="text-secondary uppercase">Lab Certifications</small>
                        </div>
                        <div class="col-6">
                            <h2 class="text-gold fw-bold mb-0">24k</h2>
                            <small class="text-secondary uppercase">Happy Members</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="produk" class="py-5" style="background: #010409;">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">The 2026 Collection</h2>
                <p class="text-gold">CURATED FOR PERFECTION</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-exclusive text-center h-100">
                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=500&q=80" class="img-fluid mb-4 grayscale hover-color" alt="Mobile">
                        <h4 class="text-white">Titanium Series</h4>
                        <p class="text-secondary px-3">Ketangguhan material pesawat terbang dalam genggaman digital.</p>
                        <button class="btn btn-outline-warning w-100 mt-4 rounded-0" data-bs-toggle="modal" data-bs-target="#modal1">Explore Detail</button>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-exclusive text-center h-100">
                        <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=500&q=80" class="img-fluid mb-4" alt="Laptop">
                        <h4 class="text-white">Neural Core Laptop</h4>
                        <p class="text-secondary px-3">Pemrosesan AI yang mampu berpikir 10x lebih cepat dari manusia.</p>
                        <button class="btn btn-outline-warning w-100 mt-4 rounded-0" data-bs-toggle="modal" data-bs-target="#modal2">Explore Detail</button>
                    </div>
                </div>
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-exclusive text-center h-100">
                        <img src="https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=500&q=80" class="img-fluid mb-4" alt="Tablet">
                        <h4 class="text-white">Studio Optic</h4>
                        <p class="text-secondary px-3">Sensor kamera medium format terkecil yang pernah diciptakan.</p>
                        <button class="btn btn-outline-warning w-100 mt-4 rounded-0" data-bs-toggle="modal" data-bs-target="#modal3">Explore Detail</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h2 class="section-title">Knowledge Base</h2>
                    <p class="text-secondary">Pertanyaan yang sering diajukan oleh komunitas kolektor kami.</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
                                    Apakah semua produk memiliki asuransi?
                                </button>
                            </h2>
                            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary">
                                    Tentu. Setiap pembelian di GAWAI mencakup asuransi penuh "GawaiCare Global" selama 2 tahun pertama tanpa biaya tambahan.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                                    Bagaimana sistem pengiriman internasional?
                                </button>
                            </h2>
                            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary">
                                    Kami bekerjasama dengan kurir prioritas udara untuk memastikan paket tiba dalam 48 jam ke seluruh dunia dengan kemasan vakum anti-benturan.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-premium">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h3 class="text-gold mb-4">GAWAI.</h3>
                    <p class="text-secondary">Menyediakan standar baru bagi mereka yang tidak mengenal kompromi dalam teknologi.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 ms-auto">
                    <h6 class="text-white fw-bold mb-4">CURATION</h6>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2">Smartphones</li>
                        <li class="mb-2">Computing</li>
                        <li class="mb-2">Audio Tech</li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-4">PRIVACY</h6>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2">Terms of Service</li>
                        <li class="mb-2">Concierge Policy</li>
                        <li class="mb-2">Data Protection</li>
                    </ul>
                </div>
            </div>
            <div class="text-center mt-5 pt-5 border-top border-dark">
                <p class="text-secondary small">&copy; 2026 GAWAI EXCLUSIVE CURATOR. DIBUAT UNTUK INOVASI.</p>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="modal1" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: 2px solid var(--gold-accent);">
                <div class="modal-body p-5">
                    <h3 class="text-gold mb-4">Titanium Insight</h3>
                    <p class="text-secondary">Menggunakan Grade 5 Titanium, kami memastikan bobot teringan namun dengan struktur yang paling kuat di industri smartphone saat ini.</p>
                    <button class="btn btn-gold w-100" data-bs-dismiss="modal">Close Discovery</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1200, once: true });
    </script>
</body>
</html>