<!-- footer.php -->
<footer>
    <div class="footer-container">
        <div class="footer-col">
            <h3>Tentang Kami</h3>
            <ul>
                <li><a href="profil.php">Profil Dinas</a></li>
                <li><a href="layanan.php">Layanan</a></li>
                <li><a href="galeri.php">Galeri</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Ikuti Kami</h3>
            <ul>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">Twitter</a></li>
                <li><a href="https://www.instagram.com/pertanahandisperkimtan?igsh=MTJnajc3cnJrcmRsNw==">Instagram</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Kontak</h3>
            <ul>
                <li><a href="kontak.php">Hubungi Kami</a></li>
                <li><a href="kontak.php">Saran dan Masukan</a></li>
            </ul>
        </div>
    </div>

    <div class="social-links">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="https://www.instagram.com/pertanahandisperkimtan?igsh=MTJnajc3cnJrcmRsNw=="><i class="fab fa-instagram"></i></a>
    </div>

    <div class="copyright">
        &copy; Prakerin SMKN 1 MAJA 2025 Bidang Pertanahan - Kabupaten Majalengka. Semua hak dilindungi.
    </div>
        <a href="admin/login_admin.php" class="btn btn-light btn-login-admin">Login Admin</a>
</footer>

<style>
    footer {
            background-color: var(--dark-color);
            color: var(--text-light);
            padding: 2rem 0;
            text-align: center;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            padding: 0 1rem;
        }

        .footer-col h3 {
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.5rem;
        }

        .footer-col ul li a {
            color: var(--text-light);
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .footer-col ul li a:hover {
            opacity: 1;
        }

        .social-links {
            display: flex;
            justify-content: center;
            margin-top: 1rem;
            gap: 1rem;
        }

        .social-links a {
            color: var(--text-light);
            font-size: 1.5rem;
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .social-links a:hover {
            opacity: 1;
        }

        .copyright {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.9rem;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
            }

            .logo {
                margin-bottom: 1rem;
            }

            .navbar-links {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }

            .hero-content h2 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .fade-in {
            animation: fadeIn 1s ease-in;
        }

        footer {
    background-color: var(--dark-color);
    color: var(--text-light);
    padding: 2rem 0;
    text-align: center;
    position: relative; /* Penting untuk referensi tombol */
}

/* Tombol Login Admin di pojok kiri bawah */
footer .btn-login-admin {
    position: absolute;
    right: 1rem; /* jarak dari kanan */
    bottom: 1rem; /* jarak dari bawah */
}

</style>