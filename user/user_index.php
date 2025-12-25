<?php
session_start();

// 1. ตรวจสอบว่าล็อกอินหรือยัง?
if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php"); // ถอยกลับไป 1 ชั้นเพื่อหา login.php
    exit();
}

// 2. ตรวจสอบสิทธิ์ (Admin เข้ามาดูได้, Member เข้าได้)
if ($_SESSION['role'] !== 'member' && $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CATVENGERS - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
    :root {
        --footer-bg: #2c2c2c;
        --footer-gold: #eec643;
        --footer-text: #f0f0f0;
    }

    /* ใช้ฟอนต์ Prompt ทั้งเว็บ */
    body {
        font-family: 'Prompt', sans-serif;
    }

    .custom-footer {
        background-color: var(--footer-bg);
        color: var(--footer-text);
        padding-top: 60px;
        padding-bottom: 20px;
    }

    .footer-brand {
        font-family: 'Abril Fatface', cursive;
        color: var(--footer-gold);
        font-size: 3rem;
        letter-spacing: 2px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .footer-heading {
        color: var(--footer-gold);
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .footer-divider {
        border-top: 3px solid white;
        opacity: 1;
        margin: 40px 0;
    }

    .footer-link {
        color: var(--footer-text);
        text-decoration: none;
    }
    .footer-link:hover {
        color: var(--footer-gold);
    }
    
    /* สไตล์เพิ่มเติมสำหรับ Navbar */
    .navbar-brand-custom {
        font-family: 'Abril Fatface', cursive;
        letter-spacing: 1px;
    }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg" style="background-color: #d3d0d0ff; padding: 10px;">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            
            <div class="d-flex align-items-center">
                <span class="navbar-brand-custom me-4 text-dark fs-4">CATVENGERS</span>

                <form class="d-flex" method="POST"> 
                    <button class="btn btn-dark me-2 text-white btn-sm" type="submit" name="page" value="LESSON">LESSON</button>
                    <button class="btn btn-dark me-2 text-white btn-sm" type="submit" name="page" value="Mission">Mission</button>
                    <button class="btn btn-dark me-2 text-white btn-sm" type="submit" name="page" value="Leaderboard">Leaderboard</button>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex flex-column align-items-end" style="line-height: 1.2;">
                    <span class="text-muted" style="font-size: 0.7rem;">คนหล่อ</span>
                </div>

                <a href="login.php" class="btn btn-outline-dark border-0 rounded-circle p-2 position-relative" title="เข้าสู่ระบบ / โปรไฟล์">
                    <i class="bi bi-person-circle fs-3"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </a>
                <a href="../logout.php" class="btn btn-outline-dark border-0 rounded-circle p-2 position-relative" title="ออกจากระบบ">
                    <i class="bi bi-box-arrow-right fs-3"></i> </a>
            </div>

        </div>
    </nav>

<div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/1.png" class="d-block w-100" alt="รูปที่ 1">
    </div>
    <div class="carousel-item">
      <img src="img/2.png" class="d-block w-100" alt="รูปที่ 2">
    </div>
    <div class="carousel-item">
      <img src="img/3.png" class="d-block w-100" alt="รูปที่ 3">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<footer class="custom-footer mt-auto">
    <div class="container">
        <div class="row">
            
            <div class="col-md-6 mb-4">
                <h1 class="footer-brand">CATVENGERS</h1>
                <div style="max-width: 400px; font-weight: 500;">
                    <p class="mb-1">แพลตฟอร์มเรียนรู้การเขียนโค้ดที่สนุกที่สุด!</p>
                    <p class="mb-0">สะสมแต้ม อัปเลเวล และทำภารกิจไปกับเหล่าแมวเหมียว</p>
                </div>
            </div>

            <div class="col-md-6 mb-4 text-md-start ps-md-5"> <h2 class="footer-heading">ติดต่อเรา</h2>
                <ul class="list-unstyled" style="font-weight: 500;">
                    <li class="mb-2">Phayao, Thailand</li>
                    <li class="mb-2">
                        <a href="mailto:support@catvengers.com" class="footer-link">support@catvengers.com</a>
                    </li>
                    <li class="mb-2">+66 12 345 6789</li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="row">
            <div class="col-12">
                <p class="mb-0 fw-bold" style="font-size: 0.9rem;">
                    Copyright ©2025 All rights reserved by: 
                    <span style="color: var(--footer-gold);">CATVENGERS Team</span>
                </p>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>