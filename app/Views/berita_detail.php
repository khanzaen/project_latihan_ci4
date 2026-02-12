<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Berita</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        h1 { color: #333; }
        .info { margin: 20px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #0066cc; color: white; text-decoration: none; border-radius: 3px; }
        .btn:hover { background: #004999; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?= $title ?? 'Detail Berita' ?></h1>
        <div class="info">
            <p><strong>ID Berita:</strong> <?= $id ?? '-' ?></p>
            <p><?= $content ?? 'Konten berita tidak tersedia' ?></p>
        </div>
        
        <a href="<?= base_url('berita') ?>" class="btn">Kembali</a>
    </div>
</body>
</html>
