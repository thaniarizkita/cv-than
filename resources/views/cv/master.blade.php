<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV | {{ $biodata->nama_lengkap ?? 'Curriculum Vitae' }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --soft-teal: rgba(178, 216, 216, 1); 
            --soft-pink: hsla(351, 100%, 86%, 1.00); 
            --cream-white: #FAF9F6; 
            --dark-text: #333333;
            --dark-sky: #1a2a3a; 
        }

        /* 💡 KEYFRAMES UNTUK ANIMASI KEDIPAN BINTANG */
        @keyframes twinkle {
            0%, 100% { opacity: 0.7; }
            50% { opacity: 1; }
        }

        /* KEYFRAMES UNTUK BINTANG MELAYANG (opsional) */
        @keyframes floatStars {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-5px) rotate(2deg); }
            50% { transform: translateY(0) rotate(-2deg); }
            75% { transform: translateY(5px) rotate(2deg); }
        }

        body {
            background-color: var(--dark-sky); 
            font-family: 'Poppins', sans-serif;
            color: var(--dark-text);
            margin: 0;
            padding: 0;
            position: relative; 
            min-height: 100vh;
            /* Memberikan ruang di bagian atas body agar konten pertama tidak tertutup navbar */
            padding-top: 70px; 
        }

        /* ----------------------------------------------------- */
        /* 🛠️ SOLUSI NAVIGASI: Menggeser Target Scroll */
        /* ----------------------------------------------------- */
        /* Properti ini mencegah navbar fixed menutupi judul bagian saat link diklik */
        section[id] { 
            scroll-margin-top: 100px; /* Nilai harus lebih besar dari tinggi navbar */
        }
        
        /* 🌠 CONTAINER UNTUK BINTANG-BINTANG */
        .stars-container {
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            pointer-events: none;
            overflow: hidden;
            z-index: -1; 
        }

        /* --- GENERASI BINTANG MENGGUNAKAN BOX-SHADOW --- */
        /* Layer 1: Bintang kecil */
        .stars-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 1px;
            height: 1px;
            background: transparent;
            box-shadow: 
                200px 300px #fff, 800px 120px #fff, 1200px 500px #fff, 
                50px 700px #fff, 1000px 800px #fff, 300px 100px #fff,
                600px 450px #fff, 150px 200px #fff, 950px 600px #fff,
                400px 900px #fff, 1100px 250px #fff, 750px 70px #fff,
                100px 400px #fff, 500px 550px #fff, 900px 350px #fff,
                1300px 150px #fff, 250px 850px #fff, 700px 950px #fff,
                450px 50px #fff, 1150px 700px #fff, 
                100px 100px #fff, 200px 500px #fff, 400px 250px #fff,
                600px 800px #fff, 800px 300px #fff, 1000px 50px #fff,
                1200px 700px #fff, 50px 200px #fff, 300px 600px #fff,
                700px 100px #fff, 900px 450px #fff, 1100px 900px #fff,
                250px 750px #fff, 550px 150px #fff, 750px 650px #fff,
                950px 50px #fff, 150px 950px #fff, 450px 700px #fff,
                650px 300px #fff, 850px 850px #fff, 1050px 100px #fff,
                50px 500px #fff, 200px 900px #fff, 400px 400px #fff,
                600px 150px #fff, 800px 750px #fff, 1000px 200px #fff,
                1200px 950px #fff, 350px 50px #fff, 550px 800px #fff,
                750px 350px #fff, 950px 600px #fff, 1150px 150px #fff,
                100px 700px #fff, 300px 300px #fff, 500px 900px #fff,
                700px 250px #fff, 900px 800px #fff, 1100px 400px #fff; 
            animation: twinkle 5s linear infinite, floatStars 20s linear infinite;
        }

        /* Layer 2: Bintang ukuran sedang */
        .stars-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 2px;
            height: 2px;
            background: transparent;
            box-shadow: 
                100px 50px rgba(255,255,255,0.8), 500px 700px rgba(255,255,255,0.8), 
                900px 200px rgba(255,255,255,0.8), 1300px 600px rgba(255,255,255,0.8),
                250px 400px rgba(255,255,255,0.8), 700px 900px rgba(255,255,255,0.8),
                1100px 100px rgba(255,255,255,0.8), 400px 250px rgba(255,255,255,0.8),
                800px 500px rgba(255,255,255,0.8), 100px 800px rgba(255,255,255,0.8),
                600px 100px rgba(255,255,255,0.8), 1200px 300px rgba(255,255,255,0.8),
                300px 600px rgba(255,255,255,0.8), 850px 50px rgba(255,255,255,0.8),
                150px 300px rgba(255,255,255,0.8), 550px 950px rgba(255,255,255,0.8),
                1000px 400px rgba(255,255,255,0.8), 200px 150px rgba(255,255,255,0.8),
                750px 750px rgba(255,255,255,0.8), 1150px 250px rgba(255,255,255,0.8),
                450px 850px rgba(255,255,255,0.8), 950px 100px rgba(255,255,255,0.8),
                50px 450px rgba(255,255,255,0.8), 650px 650px rgba(255,255,255,0.8);
            animation: twinkle 7s linear infinite reverse, floatStars 25s linear infinite reverse;
        }


        /* ----------------------------------------------------- */
        /* 🛠️ PERBAIKAN UTAMA: Mengunci Navbar dengan Position: fixed */
        /* ----------------------------------------------------- */
        .navbar {
            background-color: var(--soft-teal) !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1030; 
        }

        .section-header {
            color: var(--soft-pink);
            border-bottom: 3px solid var(--soft-teal);
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); 
            position: relative;
            z-index: 1; 
            background-color: rgba(255, 255, 255, 0.9); 
        }

        .cute-icon {
            color: var(--soft-pink);
            font-size: 1.5rem;
            margin-right: 10px;
        }

        .profile-img {
            border: 5px solid var(--soft-teal);
            border-radius: 50%;
            object-fit: cover;
            width: 150px;
            height: 150px;
        }
        
        .timeline-item {
            position: relative;
            padding-left: 20px;
            margin-bottom: 20px;
            border-left: 2px solid var(--soft-pink);
        }

        .timeline-item::before {
            content: '✨'; 
            position: absolute;
            left: -18px;
            top: 0;
            background: var(--cream-white);
            border-radius: 50%;
            padding: 3px;
        }

        .progress-bar {
            background-color: var(--soft-pink) !important;
        }
        
        /* ----------------------------------------------------- */
        /* 💖 Styling Tombol Kontak Saya - Gradient seperti Welcome Page */
        /* ----------------------------------------------------- */
        .btn-kontak-saya {
            display: inline-block;
            margin-top: 20px; /* Sesuai welcome page */
            padding: 15px 30px; /* Sesuai welcome page */
            background: linear-gradient(45deg, var(--soft-teal), var(--dark-sky)); /* Gradient 45deg dari soft-teal ke dark-sky */
            color: white !important; /* Warna teks putih */
            text-decoration: none; 
            border-radius: 50px; /* Border-radius 50px */
            font-weight: bold; /* Font-weight bold */
            font-size: 1.1em; /* Font-size 1.1em */
            transition: all 0.3s ease; /* Transition sama */
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /* Box-shadow sama */
            overflow: hidden; 
            position: relative; 
        }

        .btn-kontak-saya i {
            margin-right: 8px;
            transform: translateX(0); 
            transition: transform 0.3s ease, opacity 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .btn-kontak-saya:hover {
            transform: translateY(-3px); /* Hover translateY(-3px) */
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); /* Box-shadow hover lebih besar */
            background: linear-gradient(45deg, var(--dark-sky), var(--soft-teal)); /* Gradient terbalik pada hover */
        }

        .btn-kontak-saya:hover i {
            transform: translateX(5px); /* Efek ikon pada hover */
        }
    </style>
</head>
<body>

    <div class="stars-container"></div>
    
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="{{ route('cv.index') }}#home">
                <i class="fas fa-magic"></i> CURICULUM VITAE | THANIA RIZKITA
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('cv.index') }}#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('cv.index') }}#pendidikan">Pendidikan</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('cv.index') }}#pengalaman">Pengalaman</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('cv.index') }}#keahlian">Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('cv.contact') }}">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>