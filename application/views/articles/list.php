<?php
/**
 * View: articles/list.php
 * 
 * Deskripsi: View untuk menampilkan daftar semua artikel pada halaman home
 * 
 * Data yang diterima dari Controller:
 * - $articles: Array berisi daftar artikel
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel - Website Manajemen Artikel</title>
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

        .section-title {
            font-size: 24px;
            margin-bottom: 30px;
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
            display: inline-block;
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .article-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .article-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            min-height: 60px;
            display: flex;
            align-items: center;
        }

        .article-card-header h3 {
            font-size: 16px;
            line-height: 1.4;
        }

        .article-card-body {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .article-card-meta {
            font-size: 12px;
            color: #999;
            margin-bottom: 10px;
        }

        .article-card-meta span {
            margin-right: 15px;
        }

        .article-card-excerpt {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .article-card-footer {
            padding-top: 10px;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            background-color: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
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

        .btn-primary {
            background-color: #28a745;
        }

        .btn-primary:hover {
            background-color: #218838;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: white;
            border-radius: 8px;
            color: #999;
        }

        .empty-state p {
            font-size: 16px;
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
            .articles-grid {
                grid-template-columns: 1fr;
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
                <a href="<?php echo site_url('articles/index'); ?>" class="active">Home</a>
                <a href="<?php echo site_url('articles/about'); ?>">Tentang</a>
                <a href="<?php echo site_url('articles/add'); ?>">Tambah Artikel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <div class="container">
            <h2 class="section-title">📰 Daftar Artikel Terbaru</h2>

            <?php if (!empty($articles)): ?>
                <div class="articles-grid">
                    <?php foreach ($articles as $article): ?>
                        <div class="article-card">
                            <div class="article-card-header">
                                <h3><?php echo htmlspecialchars($article['judul']); ?></h3>
                            </div>
                            <div class="article-card-body">
                                <div class="article-card-meta">
                                    <span>📅 <?php echo date('d M Y', strtotime($article['tanggal_publikasi'])); ?></span>
                                    <span>✍️ <?php echo htmlspecialchars($article['penulis']); ?></span>
                                </div>
                                <p class="article-card-excerpt">
                                    <?php echo substr(htmlspecialchars($article['konten']), 0, 150) . '...'; ?>
                                </p>
                                <div class="article-card-footer">
                                    <a href="<?php echo site_url('articles/detail/' . $article['id']); ?>" class="btn">Baca Selengkapnya →</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Belum ada artikel yang dipublikasikan.</p>
                    <a href="<?php echo site_url('articles/add'); ?>" class="btn btn-primary">Tambah Artikel Pertama</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy;  TUGAS PERTEMUAN 4.</p>
    </footer>
</body>
</html>
