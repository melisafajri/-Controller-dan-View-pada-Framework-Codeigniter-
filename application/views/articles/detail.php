<?php
/**
 * View: articles/detail.php
 * 
 * Deskripsi: View untuk menampilkan detail lengkap dari satu artikel
 * 
 * Data yang diterima dari Controller:
 * - $article: Array berisi data artikel yang akan ditampilkan
 * - $all_articles: Array berisi semua artikel (untuk sidebar)
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($article['judul']); ?> - Website Manajemen Artikel</title>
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
            line-height: 1.8;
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

        .article-layout {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 30px;
        }

        .article-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .article-header {
            margin-bottom: 30px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
        }

        .article-header h1 {
            font-size: 32px;
            margin-bottom: 15px;
            color: #333;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 14px;
            color: #666;
        }

        .article-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .article-body {
            font-size: 16px;
            line-height: 1.8;
            color: #444;
        }

        .article-body p {
            margin-bottom: 15px;
            text-align: justify;
        }

        .article-body h2 {
            font-size: 22px;
            margin: 25px 0 15px 0;
            color: #333;
        }

        .article-body h3 {
            font-size: 18px;
            margin: 20px 0 10px 0;
            color: #555;
        }

        .article-body ul,
        .article-body ol {
            margin: 15px 0 15px 30px;
        }

        .article-body li {
            margin-bottom: 8px;
        }

        .article-body code {
            background-color: #f4f4f4;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            color: #d63384;
        }

        .article-body pre {
            background-color: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            margin: 15px 0;
            border-left: 4px solid #667eea;
        }

        .article-body pre code {
            color: #333;
            background: none;
            padding: 0;
        }

        .article-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            display: flex;
            gap: 10px;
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

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebar-widget {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .sidebar-widget h3 {
            font-size: 16px;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .related-articles {
            list-style: none;
        }

        .related-articles li {
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .related-articles li:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .related-articles a {
            color: #667eea;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .related-articles a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .breadcrumb {
            font-size: 13px;
            margin-bottom: 20px;
            color: #666;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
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
            .article-layout {
                grid-template-columns: 1fr;
            }

            .article-header h1 {
                font-size: 24px;
            }

            .article-content {
                padding: 20px;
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
                <a href="<?php echo site_url('articles/add'); ?>">Tambah Artikel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div class="container">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="<?php echo site_url('articles/index'); ?>">Home</a> / 
                <span><?php echo htmlspecialchars(substr($article['judul'], 0, 50)); ?></span>
            </div>

            <div class="article-layout">
                <!-- Article Content -->
                <article class="article-content">
                    <div class="article-header">
                        <h1><?php echo htmlspecialchars($article['judul']); ?></h1>
                        <div class="article-meta">
                            <span>📅 <?php echo date('d F Y', strtotime($article['tanggal_publikasi'])); ?></span>
                            <span>✍️ Oleh: <?php echo htmlspecialchars($article['penulis']); ?></span>
                        </div>
                    </div>

                    <div class="article-body">
                        <?php 
                            // Menampilkan konten artikel dengan pemisahan paragraf
                            $paragraphs = explode("\n", $article['konten']);
                            foreach ($paragraphs as $paragraph) {
                                if (!empty(trim($paragraph))) {
                                    echo '<p>' . htmlspecialchars($paragraph) . '</p>';
                                }
                            }
                        ?>
                    </div>

                    <div class="article-footer">
                        <a href="<?php echo site_url('articles/index'); ?>" class="btn btn-secondary">← Kembali ke Daftar</a>
                    </div>
                </article>

                <!-- Sidebar -->
                <aside class="sidebar">
                    <!-- Widget: Artikel Terkait -->
                    <div class="sidebar-widget">
                        <h3>📖 Artikel Lainnya</h3>
                        <ul class="related-articles">
                            <?php 
                                // Menampilkan artikel lainnya (maksimal 5)
                                $count = 0;
                                foreach ($all_articles as $other_article) {
                                    if ($other_article['id'] != $article['id'] && $count < 5) {
                                        echo '<li>';
                                        echo '<a href="' . site_url('articles/detail/' . $other_article['id']) . '">';
                                        echo htmlspecialchars($other_article['judul']);
                                        echo '</a>';
                                        echo '</li>';
                                        $count++;
                                    }
                                }
                            ?>
                        </ul>
                    </div>

                    <!-- Widget: Informasi -->
                    <div class="sidebar-widget">
                        <h3>ℹ️ Informasi</h3>
                        <p style="font-size: 13px; color: #666; line-height: 1.6;">
                            Website ini adalah platform pembelajaran untuk memahami konsep Model-View-Controller (MVC) menggunakan framework CodeIgniter.
                        </p>
                    </div>

                    <!-- Widget: Navigasi -->
                    <div class="sidebar-widget">
                        <h3>🔗 Navigasi</h3>
                        <ul class="related-articles">
                            <li><a href="<?php echo site_url('articles/index'); ?>">📰 Daftar Artikel</a></li>
                            <li><a href="<?php echo site_url('articles/about'); ?>">ℹ️ Tentang Website</a></li>
                            <li><a href="<?php echo site_url('articles/add'); ?>">➕ Tambah Artikel</a></li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Website Manajemen Artikel. Dibuat untuk pembelajaran Pemrograman Web Lanjut.</p>
    </footer>
</body>
</html>
