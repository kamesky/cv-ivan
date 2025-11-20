<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio - Ivan Braja Mustika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --success-color: #28a745;
            --bg-color: #ffffff;
            --text-color: #333333;
            --card-bg: #ffffff;
            --border-color: #dee2e6;
            --hero-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .dark-mode {
            --primary-color: #7c93e6;
            --secondary-color: #8a68a8;
            --bg-color: #1a1a1a;
            --text-color: #ffffff;
            --card-bg: #2d2d2d;
            --border-color: #444444;
            --hero-bg: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }

        .hero-section {
            background: var(--hero-bg);
            color: white;
            padding: 5rem 0;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.1);
            z-index: 1;
        }

        .hero-section .container {
            position: relative;
            z-index: 2;
        }

        .profile-avatar {
            width: 180px;
            height: 180px;
            border: 5px solid rgba(255,255,255,0.9);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
        }

        .portfolio-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid var(--border-color);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            background-color: var(--card-bg);
            height: 100%;
        }

        .portfolio-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .about-section {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 3rem;
            margin-bottom: 3rem;
            border: 1px solid var(--border-color);
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .skill-badge {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 10px 18px;
            border-radius: 25px;
            margin: 6px;
            display: inline-block;
            font-size: 0.9rem;
            font-weight: 500;
            transition: transform 0.2s;
        }

        .skill-badge:hover {
            transform: scale(1.05);
        }

        .education-info {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 1.5rem 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-top: 1.5rem;
        }

        .education-info .row {
            align-items: center;
        }

        .education-info .col-md-6:first-child {
            border-right: 1px solid rgba(255, 255, 255, 0.3);
        }

        .education-item {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }

        .education-icon {
            font-size: 1.5rem;
            margin-right: 12px;
            width: 30px;
            text-align: center;
        }

        .dark-mode-toggle {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 1000;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 50%;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 3px 15px rgba(0,0,0,0.1);
        }

        .dark-mode-toggle:hover {
            transform: scale(1.1) rotate(15deg);
        }

        .alert {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
        }

        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 2px;
        }

        .contact-icon {
            transition: transform 0.3s ease;
        }

        .contact-icon:hover {
            transform: scale(1.2);
        }

        .card-img-top {
            height: 220px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .portfolio-card:hover .card-img-top {
            transform: scale(1.05);
        }

        .btn-group .btn {
            border-radius: 8px;
            margin: 2px;
            font-weight: 500;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 3rem 0;
            }
            
            .profile-avatar {
                width: 140px;
                height: 140px;
            }
            
            .about-section {
                padding: 2rem;
            }
            
            .education-info {
                padding: 1.25rem 1.5rem;
            }
            
            .education-info .col-md-6:first-child {
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.3);
                padding-bottom: 1rem;
                margin-bottom: 1rem;
            }
            
            .education-item {
                justify-content: flex-start;
            }
        }

        /* Horizontal layout improvements */
        .horizontal-layout {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
        }

        .horizontal-item {
            display: flex;
            align-items: center;
            flex: 1;
        }

        .horizontal-divider {
            width: 1px;
            height: 40px;
            background: rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    <!-- Dark Mode Toggle -->
    <div class="dark-mode-toggle" id="darkModeToggle">
        <i class="fas fa-moon" id="darkModeIcon"></i>
    </div>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <img src="{{ asset('storage/your-photo.jpg') }}" 
                 class="profile-avatar rounded-circle mb-4" 
                 alt="Ivan Braja Mustika"
                 onerror="this.src='https://ui-avatars.com/api/?name=Ivan+Braja+Mustika&size=180&background=667eea&color=fff&bold=true'">
            
            <h1 class="display-4 fw-bold mb-3">Ivan Braja Mustika</h1>
            <p class="lead mb-4 fs-5">Mahasiswa Teknik Informatika</p>
            
            <!-- Education Information - Horizontal Layout -->
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="education-info">
                        <div class="horizontal-layout">
                            <div class="horizontal-item justify-content-center justify-content-md-start">
                                <i class="fas fa-university education-icon"></i>
                                <div class="text-start">
                                    <div class="fw-bold fs-6">Universitas Muhammadiyah Sukabumi</div>
                                </div>
                            </div>
                            
                            <div class="horizontal-divider d-none d-md-block"></div>
                            
                            <div class="horizontal-item justify-content-center justify-content-md-start">
                                <i class="fas fa-graduation-cap education-icon"></i>
                                <div class="text-start">
                                    <div class="fw-semibold fs-6">S1 Teknik Informatika</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- About Section -->
        <div class="about-section">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="section-title">
                        <i class="fas fa-user me-3"></i>
                        Tentang Saya
                    </h3>
                    <p class="mb-4 fs-6">
                        Saya adalah mahasiswa S1 Teknik Informatika di Universitas Muhammadiyah Sukabumi 
                        yang passionate dalam pengembangan web dan teknologi. Memiliki ketertarikan 
                        dalam bidang web development khususnya menggunakan framework Laravel dan 
                        teknologi modern lainnya.
                    </p>
                    <div class="mb-4">
                        <h5 class="fw-semibold mb-3">Skills & Technologies</h5>
                        <div class="d-flex flex-wrap">
                            <span class="skill-badge">
                                <i class="fas fa-code me-2"></i>Laravel
                            </span>
                            <span class="skill-badge">
                                <i class="fab fa-php me-2"></i>PHP
                            </span>
                            <span class="skill-badge">
                                <i class="fas fa-database me-2"></i>MySQL
                            </span>
                            <span class="skill-badge">
                                <i class="fab fa-js me-2"></i>JavaScript
                            </span>
                            <span class="skill-badge">
                                <i class="fab fa-bootstrap me-2"></i>Bootstrap
                            </span>
                            <span class="skill-badge">
                                <i class="fab fa-html5 me-2"></i>HTML/CSS
                            </span>
                            <span class="skill-badge">
                                <i class="fab fa-git-alt me-2"></i>Git
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                         style="width: 150px; height: 150px; background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                        <i class="fas fa-laptop-code fa-4x text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Portfolio Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="section-title mb-0">
                <i class="fas fa-briefcase me-3"></i>
                My Portfolio Projects
            </h3>
            <a href="{{ route('portfolios.create') }}" class="btn btn-primary-custom">
                <i class="fas fa-plus me-2"></i>Tambah Portfolio
            </a>
        </div>

        <!-- Portfolio Grid -->
        <div class="row">
            @foreach($portfolios as $portfolio)
            <div class="col-xl-4 col-lg-6 mb-4">
                <div class="card portfolio-card">
                    @if($portfolio->photo)
                        <img src="{{ asset('storage/' . $portfolio->photo) }}" 
                             class="card-img-top" 
                             alt="{{ $portfolio->name }}">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-image fa-4x text-muted"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-primary">{{ $portfolio->name }}</h5>
                        <p class="card-text flex-grow-1 text-muted">{{ Str::limit($portfolio->description, 120) }}</p>
                        
                        <div class="mt-3 d-flex flex-wrap gap-2">
                            <a href="{{ route('portfolios.show', $portfolio->id) }}" 
                               class="btn btn-info btn-sm text-white flex-fill">
                                <i class="fas fa-eye me-1"></i>Detail
                            </a>
                            <a href="{{ route('portfolios.edit', $portfolio->id) }}" 
                               class="btn btn-warning btn-sm text-white flex-fill">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <form action="{{ route('portfolios.destroy', $portfolio->id) }}" 
                                  method="POST" class="d-inline flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100" 
                                        onclick="return confirm('Yakin hapus portfolio ini?')">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            @if($portfolios->count() == 0)
            <div class="col-12 text-center py-5">
                <i class="fas fa-folder-open fa-4x text-muted mb-4"></i>
                <h4 class="text-muted mb-3">Belum ada portfolio</h4>
                <p class="text-muted mb-4">Klik tombol "Tambah Portfolio" untuk membuat portfolio pertama Anda</p>
                <a href="{{ route('portfolios.create') }}" class="btn btn-primary-custom">
                    <i class="fas fa-plus me-2"></i>Buat Portfolio Pertama
                </a>
            </div>
            @endif
        </div>

        <!-- Contact Info -->
        <div class="text-center mt-5 pt-5 border-top" style="border-color: var(--border-color) !important;">
            <h3 class="section-title d-inline-block">
                <i class="fas fa-address-card me-3"></i>
                Hubungi Saya
            </h3>
            <div class="d-flex justify-content-center gap-4 mt-4 flex-wrap">
                <a href="mailto:ivan@email.com" class="text-decoration-none contact-link">
                    <div class="contact-icon mb-2">
                        <i class="fas fa-envelope fa-2x" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="small fw-semibold">Email</div>
                </a>
                <a href="#" class="text-decoration-none contact-link">
                    <div class="contact-icon mb-2">
                        <i class="fab fa-linkedin fa-2x" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="small fw-semibold">LinkedIn</div>
                </a>
                <a href="#" class="text-decoration-none contact-link">
                    <div class="contact-icon mb-2">
                        <i class="fab fa-github fa-2x" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="small fw-semibold">GitHub</div>
                </a>
                <a href="#" class="text-decoration-none contact-link">
                    <div class="contact-icon mb-2">
                        <i class="fab fa-instagram fa-2x" style="color: var(--primary-color);"></i>
                    </div>
                    <div class="small fw-semibold">Instagram</div>
                </a>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2024 Ivan Braja Mustika. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Dark Mode Functionality
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeIcon = document.getElementById('darkModeIcon');
        const body = document.body;

        // Check localStorage for dark mode preference
        if (localStorage.getItem('darkMode') === 'enabled') {
            body.classList.add('dark-mode');
            darkModeIcon.className = 'fas fa-sun';
        }

        darkModeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-mode');
            
            if (body.classList.contains('dark-mode')) {
                darkModeIcon.className = 'fas fa-sun';
                localStorage.setItem('darkMode', 'enabled');
            } else {
                darkModeIcon.className = 'fas fa-moon';
                localStorage.setItem('darkMode', 'disabled');
            }
        });

        // Fallback for photo
        function checkImage() {
            const img = document.querySelector('.profile-avatar');
            if (img.naturalWidth === 0) {
                img.src = 'https://ui-avatars.com/api/?name=Ivan+Braja+Mustika&size=180&background=667eea&color=fff&bold=true';
            }
        }

        // Check image after load
        window.addEventListener('load', checkImage);

        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>