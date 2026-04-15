<?php
/**
 * View: articles/about.php
 * 
 * Deskripsi: View untuk menampilkan informasi tentang website
 * 
 * Data yang diterima dari Controller:
 * - $website_name: Nama website
 * - $website_description: Deskripsi website
 * - $created_date: Tanggal pembuatan website
 * - $author: Nama penulis/pembuat website
 * - $purpose: Tujuan pembuatan website
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Website - Website Manajemen Artikel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        header .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }

        header p {
            font-size: 14px;
            opacity: 0.9;
        }

        nav {
            background-color: white;
            padding: 15px 0;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        nav .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: #333;
            margin: 0 15px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        nav a:hover,
        nav a.active {
            color: #667eea;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        main {
            padding: 40px 0;
        }

        .page-title {
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
            text-align: center;
        }

        .about-content {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .about-section {
            margin-bottom: 30px;
        }

        .about-section h2 {
            font-size: 22px;
            margin-bottom: 15px;
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .about-section p {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
            text-align: justify;
            margin-bottom: 15px;
        }

        .about-section ul {
            margin-left: 20px;
            margin-bottom: 15px;
        }

        .about-section li {
            margin-bottom: 10px;
            font-size: 16px;
            color: #555;
        }

        .info-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .info-box h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .info-box p {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 8px;
        }

        .info-box p:last-child {
            margin-bottom: 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 20px 0;
        }

        .feature-card {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .feature-card h4 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .feature-card p {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
            margin-top: 15px;
        }

        .btn:hover {
            background-color: #764ba2;
        }

        .btn-secondary {
            background-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        .cta-section {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .cta-section h2 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }

        .cta-section p {
            font-size: 16px;
            color: #666;
            margin-bottom: 20px;
        }

        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }

        footer p {
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .about-content,
            .cta-section {
                padding: 20px;
            }

            .page-title {
                font-size: 24px;
            }

            .about-section h2 {
                font-size: 18px;
            }

            header h1 {
                font-size: 22px;
            }

            nav .container {
                flex-direction: column;
                gap: 10px;
            }

            nav a {
                margin: 5px 10px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <h1> Website Manajemen Artikel</h1>
            <p>Platform pembelajaran konsep MVC dengan CodeIgniter</p>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <div class="container">
            <div>
                <a href="<?php echo site_url('articles/index'); ?>">Home</a>
                <a href="<?php echo site_url('articles/about'); ?>" class="active">Tentang</a>
                <a href="<?php echo site_url('articles/add'); ?>">Tambah Artikel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div class="container">
            <h2 class="page-title"> Tentang Website</h2>

            <!-- About Content -->
            <div class="about-content">
                <!-- Section 1: Deskripsi Website -->
                <div class="about-section">
                    <h2> Deskripsi Website</h2>
                    <p>
                        <?php echo htmlspecialchars($website_description); ?>
                    </p>
                </div>

                <!-- Section 2: Informasi Umum -->
                <div class="info-box">
                    <h3> Informasi Umum</h3>
                    <p><strong>Nama Website:</strong> <?php echo htmlspecialchars($website_name); ?></p>
                    <p><strong>Tanggal Pembuatan:</strong> <?php echo date('d F Y', strtotime($created_date)); ?></p>
                    <p><strong>Pembuat:</strong> <?php echo htmlspecialchars($author); ?></p>
                </div>

                <!-- Section 3: Tujuan Website -->
                <div class="about-section">
                    <h2> Tujuan Website</h2>
                    <p>
                        <?php echo htmlspecialchars($purpose); ?>
                    </p>
                </div>

                <!-- Section 4: Fitur Website -->
                <div class="about-section">
                    <h2> Fitur Website</h2>
                    <div class="features-grid">
                        <div class="feature-card">
                            <h4> Daftar Artikel</h4>
                            <p>Menampilkan daftar lengkap semua artikel yang telah dipublikasikan dengan tampilan yang menarik dan responsif.</p>
                        </div>
                        <div class="feature-card">
                            <h4> Detail Artikel</h4>
                            <p>Menampilkan konten lengkap dari setiap artikel dengan informasi metadata seperti tanggal publikasi dan penulis.</p>
                        </div>
                        <div class="feature-card">
                            <h4> Tambah Artikel</h4>
                            <p>Formulir untuk menambahkan artikel baru (simulasi). Fitur ini mendemonstrasikan penggunaan form di CodeIgniter.</p>
                        </div>
                        <div class="feature-card">
                            <h4> Navigasi Intuitif</h4>
                            <p>Navigasi yang mudah digunakan memudahkan pengunjung untuk menjelajahi berbagai halaman website.</p>
                        </div>
                        <div class="feature-card">
                            <h4> Responsif</h4>
                            <p>Website dirancang responsif dan dapat diakses dengan baik di berbagai perangkat (desktop, tablet, mobile).</p>
                        </div>
                        <div class="feature-card">
                            <h4> Desain Modern</h4>
                            <p>Menggunakan desain modern dengan palet warna yang menarik dan tata letak yang profesional.</p>
                        </div>
                    </div>
                </div>

                <!-- Section 5: Teknologi yang Digunakan -->
                <div class="about-section">
                    <h2> Teknologi yang Digunakan</h2>
                    <ul>
                        <li><strong>Framework:</strong> CodeIgniter 3.1.13</li>
                        <li><strong>Bahasa Pemrograman:</strong> PHP</li>
                        <li><strong>Frontend:</strong> HTML5, CSS3, JavaScript</li>
                        <li><strong>Pola Desain:</strong> Model-View-Controller (MVC)</li>
                        <li><strong>Database:</strong> Tidak digunakan (data statis dalam array)</li>
                    </ul>
                </div>

                <!-- Section 6: Pembelajaran -->
                <div class="about-section">
                    <h2> Konsep Pembelajaran</h2>
                    <p>
                        Website ini dirancang untuk mengajarkan konsep-konsep penting dalam pengembangan web menggunakan framework CodeIgniter:
                    </p>
                    <ul>
                        <li><strong>Model-View-Controller (MVC):</strong> Pemisahan antara logika bisnis, presentasi, dan kontrol aliran aplikasi.</li>
                        <li><strong>Controller:</strong> Menangani permintaan dari pengguna dan mengarahkan aliran aplikasi.</li>
                        <li><strong>View:</strong> Menampilkan antarmuka pengguna dengan kode HTML dan PHP.</li>
                        <li><strong>URI Routing:</strong> Memahami cara URL dipetakan ke controller dan method.</li>
                        <li><strong>Data Passing:</strong> Cara meneruskan data dari controller ke view.</li>
                        <li><strong>Form Handling:</strong> Menangani input dari form HTML (simulasi).</li>
                    </ul>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="cta-section">
                <h2>Siap Mulai Belajar?</h2>
                <p>Jelajahi berbagai artikel pembelajaran tentang CodeIgniter dan konsep MVC.</p>
                <a href="<?php echo site_url('articles/index'); ?>" class="btn">Lihat Daftar Artikel</a>
                <a href="<?php echo site_url('articles/add'); ?>" class="btn btn-secondary">Tambah Artikel Baru</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Website Manajemen Artikel. Dibuat untuk pembelajaran Pemrograman Web Lanjut.</p>
    </footer>
</body>
</html>
