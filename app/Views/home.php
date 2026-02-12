<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Profil User</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 5px; }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .btn { padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 3px; display: inline-block; margin-bottom: 20px; }
        .btn:hover { background: #0056b3; }
        .user-card { background: #f9f9f9; padding: 20px; border-radius: 5px; border-left: 4px solid #007bff; }
        .user-info { margin: 15px 0; }
        .user-info strong { color: #333; width: 150px; display: inline-block; }
        .user-info span { color: #666; }
        .table-wrap { margin-top: 30px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e0e0e0; font-size: 14px; }
        th { background: #f3f6fb; color: #333; }
        .table-title { margin: 10px 0 12px; font-weight: 600; color: #333; }
        
        .no-data { text-align: center; padding: 50px 20px; color: #999; }
        .alert { padding: 12px; background: #d4edda; color: #155724; border-radius: 3px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Profil Mahasiswa</h1>
        
        <?php if (session('success')): ?>
            <div class="alert">✓ <?= htmlspecialchars(session('success')) ?></div>
        <?php endif; ?>

        <?php if (!empty($currentUser)): ?>
            <div class="user-card">
                <div class="user-info">
                    <strong>NIM:</strong>
                    <span><?= htmlspecialchars($currentUser['nim']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Nama:</strong>
                    <span><?= htmlspecialchars($currentUser['nama']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Jurusan:</strong>
                    <span><?= htmlspecialchars($currentUser['jurusan']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Angkatan:</strong>
                    <span><?= htmlspecialchars($currentUser['angkatan']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Jenis Kelamin:</strong>
                    <span><?= htmlspecialchars($currentUser['jenis_kelamin']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Tanggal Lahir:</strong>
                    <span><?= htmlspecialchars($currentUser['tanggal_lahir']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Email:</strong>
                    <span><?= htmlspecialchars($currentUser['email']) ?></span>
                </div>
                <div class="user-info">
                    <strong>No. Telepon:</strong>
                    <span><?= htmlspecialchars($currentUser['no_telepon']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Alamat:</strong>
                    <span><?= htmlspecialchars($currentUser['alamat']) ?></span>
                </div>
                <div class="user-info">
                    <strong>Tanggal Submit:</strong>
                    <span><?= htmlspecialchars($currentUser['tanggal_submit']) ?></span>
                </div>
            </div>

            <?php if (!empty($users)): ?>
                <div class="table-wrap">
                    <div class="table-title">Semua Data Mahasiswa</div>
                    <table>
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Angkatan</th>
                                <th>Jenis Kelamin</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th>Tanggal Submit</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= htmlspecialchars($user['nim']) ?></td>
                                    <td><?= htmlspecialchars($user['nama']) ?></td>
                                    <td><?= htmlspecialchars($user['jurusan']) ?></td>
                                    <td><?= htmlspecialchars($user['angkatan']) ?></td>
                                    <td><?= htmlspecialchars($user['jenis_kelamin']) ?></td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td><?= htmlspecialchars($user['no_telepon']) ?></td>
                                    <td><?= htmlspecialchars($user['tanggal_submit']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div style="margin-top: 30px;">
                <a href="<?= base_url('user-form') ?>" class="btn">Input Data Lagi</a>
            </div>
        <?php else: ?>
            <div class="no-data">
                <p style="font-size: 48px; margin-bottom: 15px;">👤</p>
                <p>Belum ada data user</p>
                <a href="<?= base_url('user-form') ?>" class="btn" style="margin-top: 20px;">+ Input Data User</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>


