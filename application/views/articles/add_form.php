<?php
/**
 * View: articles/add_form.php
 * 
 * Deskripsi: View untuk menampilkan formulir tambah artikel baru (simulasi)
 * 
 * Data yang diterima dari Controller:
 * - $page_title: Judul halaman
 * - $form_action: URL action untuk submit form
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Artikel - Website Manajemen Artikel</title>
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

        .form-wrapper {
            max-width: 800px;
            margin: 0 auto;
        }

        .page-title {
            font-size: 32px;
            margin-bottom: 30px;
            color: #333;
            text-align: center;
        }

        .form-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 15px;
        }

        .form-group label .required {
            color: #dc3545;
            margin-left: 3px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 200px;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #999;
        }

        .form-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn {
            flex: 1;
            padding: 12px 20px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
            text-align: center;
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

        .alert {
            padding: 15px 20px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .info-box {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            margin-bottom: 30px;
        }

        .info-box h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .info-box p {
            font-size: 14px;
            color: #666;
            line-height: 1.6;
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
            .form-container {
                padding: 20px;
            }

            .page-title {
                font-size: 24px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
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
                <a href="<?php echo site_url('articles/about'); ?>">Tentang</a>
                <a href="<?php echo site_url('articles/add'); ?>" class="active">Tambah Artikel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="form-wrapper">
                <h2 class="page-title">➕ <?php echo htmlspecialchars($page_title); ?></h2>

                <!-- Info Box -->
                <div class="info-box">
                    <h3> Catatan</h3>
                    <p>
                        Form ini adalah simulasi untuk mendemonstrasikan bagaimana CodeIgniter menangani input dari form HTML. 
                        Data yang disubmit akan diproses oleh controller dan ditampilkan kembali kepada pengguna.
                    </p>
                </div>

                <!-- Flash Messages -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        ✓ <?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-error">
                        ✕ <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <div class="form-container">
                    <form method="POST" action="<?php echo htmlspecialchars($form_action); ?>" enctype="multipart/form-data">
                        
                        <!-- Field: Judul Artikel -->
                        <div class="form-group">
                            <label for="judul">
                                Judul Artikel
                                <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="judul" 
                                name="judul" 
                                placeholder="Masukkan judul artikel..." 
                                required
                                maxlength="200"
                            >
                            <div class="form-hint">Maksimal 200 karakter</div>
                        </div>

                        <!-- Field: Konten Artikel -->
                        <div class="form-group">
                            <label for="konten">
                                Konten Artikel
                                <span class="required">*</span>
                            </label>
                            <textarea 
                                id="konten" 
                                name="konten" 
                                placeholder="Masukkan konten artikel di sini..." 
                                required
                            ></textarea>
                            <div class="form-hint">Tulis konten artikel dengan detail dan jelas</div>
                        </div>

                        <!-- Field: Penulis -->
                        <div class="form-group">
                            <label for="penulis">
                                Nama Penulis
                                <span class="required">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="penulis" 
                                name="penulis" 
                                placeholder="Masukkan nama penulis..." 
                                required
                                maxlength="100"
                            >
                            <div class="form-hint">Nama lengkap penulis artikel</div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn">
                                ✓ Simpan Artikel
                            </button>
                            <a href="<?php echo site_url('articles/index'); ?>" class="btn btn-secondary">
                                ← Batal
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Additional Info -->
                <div class="info-box" style="margin-top: 30px;">
                    <h3> Cara Menggunakan Form</h3>
                    <p>
                        1. Isi semua field yang ditandai dengan tanda bintang (*)<br>
                        2. Pastikan konten artikel sudah lengkap dan jelas<br>
                        3. Klik tombol "Simpan Artikel" untuk mengirimkan form<br>
                        4. Sistem akan memvalidasi data dan menampilkan pesan konfirmasi<br>
                        5. Jika ada kesalahan, silakan perbaiki dan coba lagi
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; .TUGAS PERTEMUAN 4.</p>
    </footer>
</body>
</html>
