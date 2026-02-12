<!-- Footer -->
<footer style="
    background-color: #2c3e50;
    color: white;
    padding: 40px 20px;
    margin-top: 50px;
    border-top: 1px solid #34495e;
">
    <div style="max-width: 1200px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-bottom: 30px;">
            <!-- About -->
            <div>
                <h4 style="margin-bottom: 15px; color: #3498db;">Tentang TechNews</h4>
                <p style="color: #bdc3c7; line-height: 1.6; margin: 0;">
                    Platform berita teknologi terkemuka yang menyediakan informasi terbaru tentang perkembangan dunia digital dan inovasi teknologi.
                </p>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 style="margin-bottom: 15px; color: #3498db;">Tautan Cepat</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 8px;">
                        <a href="<?= base_url('/') ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">→ Beranda</a>
                    </li>
                    <li style="margin-bottom: 8px;">
                        <a href="<?= base_url('berita') ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">→ Berita</a>
                    </li>
                    <li style="margin-bottom: 8px;">
                        <a href="<?= base_url('mahasiswa') ?>" style="color: #bdc3c7; text-decoration: none; transition: color 0.3s;">→ Data Mahasiswa</a>
                    </li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div>
                <h4 style="margin-bottom: 15px; color: #3498db;">Kontak</h4>
                <p style="color: #bdc3c7; margin: 0; margin-bottom: 8px;">📧 info@technews.id</p>
                <p style="color: #bdc3c7; margin: 0; margin-bottom: 8px;">📞 +62 274 1234567</p>
                <p style="color: #bdc3c7; margin: 0;">📍 Yogyakarta, Indonesia</p>
            </div>
        </div>
        
        <div style="border-top: 1px solid #34495e; padding-top: 20px; text-align: center; color: #95a5a6;">
            <p style="margin: 0;">&copy; 2026 TechNews. Semua hak dilindungi. | Design dengan ❤️</p>
        </div>
    </div>
</footer>
