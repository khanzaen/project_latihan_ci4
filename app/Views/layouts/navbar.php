<!-- Navbar -->
<nav style="
    background-color: #2c3e50;
    padding: 15px 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
">
    <div style="max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 24px;">🚀</span>
            <h2 style="color: white; margin: 0; font-size: 1.5em;">TechNews</h2>
        </div>
        
        <ul style="display: flex; list-style: none; gap: 30px; margin: 0; padding: 0;">
            <li>
                <a href="<?= base_url('/') ?>" style="color: white; text-decoration: none; transition: color 0.3s;">
                    Home
                </a>
            </li>
            <li>
                <a href="<?= base_url('berita') ?>" style="color: #3498db; text-decoration: none; font-weight: bold;">
                    Berita
                </a>
            </li>
            <li>
                <a href="<?= base_url('mahasiswa') ?>" style="color: white; text-decoration: none; transition: color 0.3s;">
                    Mahasiswa
                </a>
            </li>
            <li>
                <a href="<?= base_url('user-form') ?>" style="color: white; text-decoration: none; transition: color 0.3s;">
                    User
                </a>
            </li>
        </ul>
    </div>
</nav>
