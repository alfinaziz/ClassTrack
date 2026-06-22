<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nexa Learn</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f5f7fb;
}

header{
    background:#1E3A8A;
    color:white;
    padding:20px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:28px;
    font-weight:bold;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:25px;
    font-weight:500;
}

.hero{
    min-height:85vh;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 8%;
}

.hero-text{
    max-width:550px;
}

.hero-text h1{
    font-size:52px;
    color:#1E3A8A;
    margin-bottom:20px;
}

.hero-text p{
    font-size:18px;
    color:#555;
    line-height:1.7;
    margin-bottom:30px;
}

.btn{
    display:inline-block;
    padding:14px 28px;
    background:#2563EB;
    color:white;
    text-decoration:none;
    border-radius:10px;
    transition:0.3s;
}

.btn:hover{
    background:#1E40AF;
}

.hero-image img{
    width:500px;
}

.features{
    padding:80px 8%;
    text-align:center;
}

.features h2{
    color:#1E3A8A;
    margin-bottom:40px;
    font-size:36px;
}

.card-container{
    display:flex;
    gap:25px;
    justify-content:center;
    flex-wrap:wrap;
}

.card{
    background:white;
    width:300px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.card h3{
    color:#1E3A8A;
    margin-bottom:15px;
}

footer{
    background:#1E3A8A;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}
</style>
</head>
<body>

<header>
    <div class="logo">Nexa Learn</div>

    <nav>
        <a href="#">Beranda</a>
        <a href="#">Kursus</a>
        <a href="#">Tentang</a>
        <a href="#">Kontak</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-text">
        <h1>Belajar Lebih Mudah dan Interaktif</h1>
        <p>
            Nexa Learn adalah platform pembelajaran digital yang
            membantu siswa dan guru mengakses materi, tugas,
            kuis, dan diskusi dalam satu tempat.
        </p>

        <a href="#" class="btn">Mulai Belajar</a>
    </div>

    <div class="hero-image">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" alt="Learning">
    </div>
</section>

<section class="features">
    <h2>Fitur Unggulan</h2>

    <div class="card-container">

        <div class="card">
            <h3>📚 Materi Pembelajaran</h3>
            <p>
                Akses materi pembelajaran kapan saja dan di mana saja.
            </p>
        </div>

        <div class="card">
            <h3>📝 Kuis Online</h3>
            <p>
                Kerjakan kuis secara interaktif dan dapatkan hasil otomatis.
            </p>
        </div>

        <div class="card">
            <h3>🎓 Sertifikat</h3>
            <p>
                Dapatkan sertifikat setelah menyelesaikan kursus.
            </p>
        </div>

    </div>
</section>

<footer>
    © 2026 Nexa Learn | Learning Management System
</footer>

</body>
</html>