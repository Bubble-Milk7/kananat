<?php
session_start();

// 1. เช็คว่าล็อกอินยัง?
if (empty($_SESSION['user_id'])) {
    header("Location: ../login.php"); // ถอยกลับไปหา login.php ข้างนอก
    exit();
}

// 2. เช็คว่าเป็น Admin จริงไหม? (สำคัญมาก!)
if ($_SESSION['role'] !== 'admin') {
    // ถ้าไม่ใช่ Admin ให้ถีบออกไปหน้า user หรือหน้าแรก
    header("Location: ../index.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CATVENGERS - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="admin/admin_img/22.">
    <style>
    :root {
        --footer-bg: #2c2c2c;
        --footer-gold: #eec643;
        --footer-text: #f0f0f0;
    }
    body { font-family: 'Prompt', sans-serif; }
    
    /* Theme สำหรับ Admin อาจจะเปลี่ยนสี Navbar ให้ต่างจากหน้าปกติเล็กน้อยเพื่อไม่ให้สับสน */
    .navbar-admin {
        background-color: #2c2c2c !important; /* สีเข้มแบบ Admin */
    }
    .navbar-brand-custom {
        font-family: 'Abril Fatface', cursive;
        letter-spacing: 1px;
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
    .footer-heading { color: var(--footer-gold); font-size: 1.8rem; font-weight: 600; margin-bottom: 20px; }
    .footer-divider { border-top: 3px solid white; opacity: 1; margin: 40px 0; }
    .footer-link { color: var(--footer-text); text-decoration: none; }
    .footer-link:hover { color: var(--footer-gold); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin" style="padding: 10px;">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            
            <div class="d-flex align-items-center">
                <span class="navbar-brand-custom me-4 text-warning fs-4">CATVENGERS <span class="badge bg-warning text-dark fs-6 ms-2">ADMIN</span></span>

                <form class="d-flex"> 
                    <button class="btn btn-outline-light me-2 btn-sm" type="button">Manage Users</button>
                    <button class="btn btn-outline-light me-2 btn-sm" type="button">Edit Lessons</button>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex flex-column align-items-end" style="line-height: 1.2;">
                    <span class="text-white fw-bold" style="font-size: 0.9rem;">
                        <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin'; ?>
                    </span>
                    <span class="text-warning" style="font-size: 0.7rem;">Super Administrator</span>
                </div>

                <a href="logout.php" class="btn btn-outline-warning border-0 rounded-circle p-2 position-relative" title="ออกจากระบบ">
                    <i class="bi bi-person-gear fs-3"></i>
                </a>
                <a href="../logout.php" class="btn btn-outline-warning border-0 rounded-circle p-2 position-relative" title="ออกจากระบบ">
                <i class="bi bi-power fs-3"></i> </a>
            </div>
        </div>
    </nav>

    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        
        <div class="carousel-item active">
          <img src="admin_img/1.png" class="d-block w-100" alt="Admin Banner 1">
        </div>

        <div class="carousel-item">
          <img src="admin_img/2.png" class="d-block w-100" alt="Admin Banner 2">
        </div>

        <div class="carousel-item">
          <img src="admin_img/3.png" class="d-block w-100" alt="Admin Banner 3">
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
                        <p class="mb-1">ระบบจัดการหลังบ้าน</p>
                        <p class="mb-0">สำหรับผู้ดูแลระบบเท่านั้น</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4 text-md-start ps-md-5"> 
                    <h2 class="footer-heading">ติดต่อทีม Dev</h2>
                    <ul class="list-unstyled" style="font-weight: 500;">
                        <li class="mb-2">Internal Use Only</li>
                    </ul>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="row">
                <div class="col-12">
                    <p class="mb-0 fw-bold" style="font-size: 0.9rem;">
                        Copyright ©2025 All rights reserved by: <span style="color: var(--footer-gold);">CATVENGERS Team</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>