<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 30px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #555; font-weight: 500; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px; font-family: inherit; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #0066cc; box-shadow: 0 0 5px rgba(0,102,204,0.3); }
        textarea { resize: vertical; min-height: 100px; }
        .radio-group { display: flex; gap: 20px; margin-top: 8px; }
        .radio-group label { display: flex; align-items: center; gap: 8px; margin: 0; font-weight: normal; }
        .radio-group input[type="radio"] { width: auto; margin: 0; }
        .error-message { color: #d32f2f; font-size: 14px; margin-top: 5px; }
        .btn { width: 100%; padding: 12px; background: #0066cc; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; font-weight: 600; }
        .btn:hover { background: #004999; }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #0066cc; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form Input Mahasiswa</h1>

        <?php if (isset($errors) && $errors): ?>
            <div style="background: #ffebee; padding: 15px; border-radius: 4px; margin-bottom: 20px; color: #d32f2f;">
                <?php foreach ($errors as $error): ?>
                    <p>• <?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('user-store') ?>">
            <div class="form-group">
                <label for="nim">NIM (Nomor Induk Mahasiswa) *</label>
                <input 
                    type="text" 
                    id="nim" 
                    name="nim" 
                    placeholder="Contoh: 2024010001" 
                    value="<?= old('nim') ?>"
                    required
                >
                <?php if (isset($errors['nim'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['nim']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="nama">Nama Mahasiswa *</label>
                <input 
                    type="text" 
                    id="nama" 
                    name="nama" 
                    placeholder="Masukkan nama lengkap" 
                    value="<?= old('nama') ?>"
                    required
                >
                <?php if (isset($errors['nama'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['nama']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Mahasiswa *</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="Masukkan email" 
                    value="<?= old('email') ?>"
                    required
                >
                <?php if (isset($errors['email'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="no_telepon">No. Telepon Mahasiswa *</label>
                <input 
                    type="text" 
                    id="no_telepon" 
                    name="no_telepon" 
                    placeholder="Masukkan nomor telepon" 
                    value="<?= old('no_telepon') ?>"
                    required
                >
                <?php if (isset($errors['no_telepon'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['no_telepon']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan / Program Studi *</label>
                <select id="jurusan" name="jurusan" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Teknik Informatika" <?= old('jurusan') == 'Teknik Informatika' ? 'selected' : '' ?>>Teknik Informatika</option>
                    <option value="Sistem Informasi" <?= old('jurusan') == 'Sistem Informasi' ? 'selected' : '' ?>>Sistem Informasi</option>
                    <option value="Teknik Elektro" <?= old('jurusan') == 'Teknik Elektro' ? 'selected' : '' ?>>Teknik Elektro</option>
                    <option value="Teknik Mesin" <?= old('jurusan') == 'Teknik Mesin' ? 'selected' : '' ?>>Teknik Mesin</option>
                    <option value="Teknik Sipil" <?= old('jurusan') == 'Teknik Sipil' ? 'selected' : '' ?>>Teknik Sipil</option>
                    <option value="Manajemen" <?= old('jurusan') == 'Manajemen' ? 'selected' : '' ?>>Manajemen</option>
                    <option value="Akuntansi" <?= old('jurusan') == 'Akuntansi' ? 'selected' : '' ?>>Akuntansi</option>
                </select>
                <?php if (isset($errors['jurusan'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['jurusan']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="angkatan">Angkatan *</label>
                <input 
                    type="number" 
                    id="angkatan" 
                    name="angkatan" 
                    placeholder="Contoh: 2024" 
                    min="2000" 
                    max="<?= date('Y') ?>" 
                    value="<?= old('angkatan') ?>"
                    required
                >
                <?php if (isset($errors['angkatan'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['angkatan']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin *</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= old('jenis_kelamin') == 'Laki-laki' ? 'checked' : '' ?> required>
                        Laki-laki
                    </label>
                    <label>
                        <input type="radio" name="jenis_kelamin" value="Perempuan" <?= old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' ?>>
                        Perempuan
                    </label>
                </div>
                <?php if (isset($errors['jenis_kelamin'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['jenis_kelamin']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir *</label>
                <input 
                    type="date" 
                    id="tanggal_lahir" 
                    name="tanggal_lahir" 
                    value="<?= old('tanggal_lahir') ?>"
                    max="<?= date('Y-m-d') ?>"
                    required
                >
                <?php if (isset($errors['tanggal_lahir'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['tanggal_lahir']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap *</label>
                <textarea 
                    id="alamat" 
                    name="alamat" 
                    placeholder="Masukkan alamat lengkap" 
                    required
                ><?= old('alamat') ?></textarea>
                <?php if (isset($errors['alamat'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['alamat']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Simpan Data Mahasiswa</button>
        </form>

        <div class="back-link">
            <a href="<?= base_url('home') ?>">← Kembali ke Home</a>
        </div>
    </div>
</body>
</html>
