<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV | Thania Rizkita</title>
    <style>
        :root {
            --soft-teal: rgba(178, 216, 216, 1); 
            --soft-pink: hsla(351, 100%, 86%, 1.00); 
            --cream-white: #FAF9F6; 
            --dark-text: #333333;
            --dark-sky: rgba(26, 42, 58, 1); 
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
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: var(--dark-sky); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
            overflow: hidden;
            position: relative;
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

        .box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 50px;
            text-align: center;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            animation: fadeInUp 1s ease-out;
            position: relative;
        }

        .box::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            background: linear-gradient(45deg, var(--soft-pink), var(--soft-teal));
            border-radius: 25px;
            z-index: -1;
            animation: rotate 4s linear infinite;
        }

        .profile-img {
            border: 5px solid var(--soft-teal);
            border-radius: 50%;
            object-fit: cover;
            width: 150px;
            height: 150px;
            margin-bottom: 20px;
            animation: fadeInUp 1.5s ease-out;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-img:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(178, 216, 216, 0.5);
        }

        h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            color: white; /* Mengubah ke warna putih agar lebih terlihat */
            text-shadow: 0 0 10px var(--soft-pink), 0 0 20px var(--soft-teal), 0 0 30px rgba(255, 255, 255, 0.5); /* Menambahkan text-shadow untuk efek glow yang lebih kuat */
            animation: glow 2s ease-in-out infinite alternate;
        }

        p {
            font-size: 1.2em;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 15px 30px;
            background: linear-gradient(45deg, var(--soft-teal), var(--dark-sky));
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 1.1em;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        a:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            background: linear-gradient(45deg, var(--dark-sky), var(--soft-teal));
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes glow {
            from { text-shadow: 0 0 10px rgba(255, 182, 193, 0.5), 0 0 20px rgba(178, 216, 216, 0.8), 0 0 30px rgba(255, 255, 255, 0.5); }
            to { text-shadow: 0 0 20px rgba(255, 182, 193, 0.8), 0 0 30px rgba(178, 216, 216, 1), 0 0 40px rgba(255, 255, 255, 0.8); }
        }
    </style>
</head>
<body>
    <div class="stars-container"></div>
    <div class="box">
        <img src="/img/profile.jpg" alt="Foto Profil Thania Rizkita" class="profile-img">
        <h1>Selamat Datang di Curiculum Vitae Thania Rizkita!</h1>
        <p>Jelajahi perjalanan profesional dan portofolio saya.</p>
        <a href="/home">Lihat Portofolio</a>
    </div>
</body>
</html>