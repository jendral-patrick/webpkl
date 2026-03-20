<header>
    <div class="header-container">
        <div class="logo">
            <img src="img/diinas_kedua.png" alt="Logo Dinas Pertanahan">
            <div class="logo-text">
                <h1>Bidang Pertanahan dan PSU</h1>
                <h3>Dinas Perumahan Kawasan Permukiman dan Pertanahan</h3>
                <p>Kabupaten Majalengka</p>
            </div>
        </div>

        <div class="navbar-links">
            <a href="index.php" style="color: white; text-decoration: none;">Home</a>
            <a href="profil.php" style="color: white; text-decoration: none;">Profil</a>
            <a href="layanan.php" style="color: white; text-decoration: none;">Layanan</a>
            <a href="agenda.php" style="color: white; text-decoration: none;">Agenda</a>
            <a href="galeri.php" style="color: white; text-decoration: none;">Galeri</a>
            <a href="kontak.php" style="color: white; text-decoration: none;">Kontak</a>
        </div>

        <div class="logo">
            <img src="img/logo.png" alt="Logo Majalengka">
        </div>
    </div>
</header>

<style>
    :root {
    --primary-color: #2E7D32;
    --text-light: #fff;
}

/* ===== HEADER ===== */
header {
    background-color: var(--primary-color);
    color: var(--text-light);
    padding: 1rem 0;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    flex-wrap: wrap;
    padding: 0 1rem;
}

/* Logo kiri dan kanan */
.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img {
    height: 60px;
}

.logo-text h1 {
    font-size: 1.3rem;
    margin-bottom: 0.25rem;
}

.logo-text h3 {
    font-size: 1rem;
    font-weight: 400;
    opacity: 0.9;
}

.logo-text p {
    font-size: 0.8rem;
    opacity: 0.8;
}

/* ===== NAVBAR ===== */
.navbar-links {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    align-items: center;
}

.navbar-links a {
    color: var(--text-light);
    text-decoration: none;
    font-weight: 500;
    transition: opacity 0.3s, transform 0.2s;
}

.navbar-links a:hover {
    opacity: 0.8;
    transform: scale(1.05);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 900px) {
    .header-container {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }

    .navbar-links {
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .logo img {
        height: 50px;
    }

    .logo-text h1 {
        font-size: 1.1rem;
    }

    .logo-text h3 {
        font-size: 0.9rem;
    }
}
</style>