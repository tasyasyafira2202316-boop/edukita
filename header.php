<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="http://localhost/edukita/"> <!-- Pastikan path aset dari root -->
    <title>EduKita - Kolaborasi PKN & Bahasa Arab</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header style="clear: both; background: linear-gradient(to right, #007BFF, #00BFFF); color: white; text-align: center; padding: 20px; position: relative;">
        <!-- Logo Terintegrasi: Float left, ukuran 100px – Sesuaikan width/height jika perlu -->
        <img src="assets/images/logo.jpg" alt="Logo EduKita" width="100" height="100" style="float: left; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); margin-right: 20px;">
        
        <!-- Judul dan Deskripsi: Adjust margin untuk akomodasi logo -->
        <div style="margin-left: 130px; text-align: left; display: inline-block; vertical-align: middle;">
            <h1>EduKita: Pembelajaran PKN dengan Sentuhan Bahasa Arab</h1>
            <p>Untuk Siswa SMA/SMK </p>
        </div>
    </header>
    <?php include 'menu.php'; ?>
    <div class="container">
        <div class="main">
            <div class="sidebar">
                <h3>Menu Cepat</h3>
                <ul style="list-style: none; padding: 0;">
                    <li><a href="materi/pancasila.php">Pancasila</a></li>
                    <li><a href="quiz/quiz.php">Coba Quiz</a></li>
                    <li><a href="tentang.php">Tentang</a></li>
                    <li><a href="index.php">Home</a></li>
                </ul>
            </div>
            <div class="content">