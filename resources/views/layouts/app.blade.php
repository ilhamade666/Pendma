<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PENDMA')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 15px 40px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .logo-section:hover {
            opacity: 0.8;
            transform: translateY(-2px);
        }

        .logo-section h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .logo-section p {
            font-size: 12px;
            opacity: 0.9;
            margin: 0;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-menu a:hover {
            opacity: 0.8;
        }

        .admin-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .admin-btn:hover {
            background: white;
            color: #1e3a8a;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .dropdown-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 0px);
            left: 0;
            background: white;
            min-width: 280px;
            border-radius: 6px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 1001;
            overflow: hidden;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
            animation: slideDown 0.2s ease;
        }

        /* Invisible bridge untuk prevent dropdown dari hilang */
        .dropdown::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 10px;
            z-index: 1000;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #333;
            padding: 14px 16px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }

        .dropdown-menu a:last-child {
            border-bottom: none;
        }

        .dropdown-menu a:hover {
            background: #f5f7fa;
            color: #1e3a8a;
            padding-left: 20px;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 2px;
        }

        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        footer {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 30px 40px;
            text-align: center;
            margin-top: 50px;
        }

        footer p {
            font-size: 13px;
            opacity: 0.9;
            margin: 0;
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
            }

            .header-container {
                flex-wrap: wrap;
            }

            .logo-section h1 {
                font-size: 18px;
            }

            .logo-section p {
                font-size: 10px;
            }

            .nav-menu {
                display: none;
                gap: 15px;
                flex-direction: column;
                width: 100%;
                margin-top: 15px;
                padding-top: 15px;
                border-top: 1px solid rgba(255, 255, 255, 0.2);
            }

            .nav-menu.active {
                display: flex;
            }

            .nav-menu a {
                font-size: 14px;
            }

            .hamburger {
                display: flex;
            }

            .dropdown-menu {
                position: static;
                background: rgba(30, 58, 138, 0.05);
                box-shadow: none;
                margin-top: 0;
                min-width: auto;
                border-radius: 0;
            }

            .dropdown:hover .dropdown-menu {
                display: none;
            }

            .dropdown-menu.active {
                display: block;
            }

            .dropdown-menu.active a {
                padding-left: 24px;
            }

            main {
                padding: 20px 15px;
            }

            footer {
                padding: 20px 15px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <header>
        <div class="header-container">
            <a href="/" class="logo-section" style="color: white; text-decoration: none;">
                <div>
                    <h1>Sistem Informasi Layanan Pendidikan Madrasah</h1>
                    <p>Kantor Kementerian Agama Kabupaten Nganjuk</p>
                </div>
            </a>
            <button class="hamburger" onclick="toggleMenu()">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="nav-menu" id="navMenu">
                <a href="/">Beranda</a>
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Informasi ▼</a>
                    <div class="dropdown-menu" id="infoDropdown">
                        <a href="https://lookerstudio.google.com/reporting/cf1501c2-4a4f-4c3d-a612-b4d9cd1f283a" target="_blank">
                            📋 Data Pendidikan Madrasah
                        </a>
                        <a href="https://lookerstudio.google.com/reporting/4e4d5fcb-d6ff-433e-872d-8bf5792947dd" target="_blank">
                            📋 Data Guru & Tenaga Kependidikan
                        </a>
                    </div>
                </div>
                <a href="/informasi">Pengumuman</a>
                <a href="/list_layanan">Layanan</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>© 2025 Kementerian Agama - Seksi Pendidikan Madrasah Kantor Kementerian Agama Kabupaten Nganjuk</p>
    </footer>

    <script>
        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            navMenu.classList.toggle('active');
        }

        function toggleDropdown(e) {
            e.preventDefault();
            const dropdown = e.target.closest('.dropdown');
            const menu = dropdown.querySelector('.dropdown-menu');
            menu.classList.toggle('active');
            
            // Close other dropdowns
            document.querySelectorAll('.dropdown-menu.active').forEach(m => {
                if (m !== menu) {
                    m.classList.remove('active');
                }
            });
        }

        // Close dropdown when a link is clicked
        document.querySelectorAll('.dropdown-menu a').forEach(link => {
            link.addEventListener('click', function(e) {
                // Only close if it's not an external link or has specific behavior
                if (this.target === '_blank' || this.href.includes('lookerstudio')) {
                    return;
                }
                document.getElementById('navMenu').classList.remove('active');
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('active'));
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            const header = document.querySelector('header');
            if (!header.contains(e.target)) {
                document.getElementById('navMenu').classList.remove('active');
                document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('active'));
            }
        });
    </script>
</body>
</html>
