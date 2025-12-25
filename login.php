<?php
session_start();
require_once 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = $_POST['username'];
    $pass_input = $_POST['password'];

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :user OR email = :user");
        $stmt->bindParam(':user', $user_input);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass_input, $user['password'])) {
            // --- ล็อกอินสำเร็จ ---
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['level'] = $user['level'];

            // [จุดสำคัญ] แยกทางเดินตาม Role
            if ($user['role'] == 'admin') {
                // ถ้าเป็น Admin -> ไปที่โฟลเดอร์ admin
                header("Location: admin/admin_index.php");
            } elseif ($user['role'] == 'member') { 
                // ถ้าเป็น Member -> ไปที่โฟลเดอร์ user
                header("Location: user/user_index.php");
            } else {
                // Role อื่นๆ -> กลับหน้าหลัก
                header("Location: index.php");
            }
            exit();

        } else {
            $error_message = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!";
        }
    } catch(PDOException $e) {
        $error_message = "ระบบขัดข้อง: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - CATVENGERS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --footer-bg: #2c2c2c; --footer-gold: #eec643; --footer-text: #f0f0f0; --bg-light: #f8f9fa; }
        body { font-family: 'Prompt', sans-serif; background-color: var(--bg-light); display: flex; flex-direction: column; min-height: 100vh; }
        .login-section { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 0; }
        .card-login { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); overflow: hidden; }
        .login-header { background-color: var(--footer-bg); color: var(--footer-gold); padding: 30px 20px; text-align: center; }
        .brand-title { font-family: 'Abril Fatface', cursive; font-size: 2.5rem; letter-spacing: 2px; text-transform: uppercase; }
        .login-body { padding: 40px; background-color: white; }
        .form-control { border-radius: 8px; padding: 12px; border: 1px solid #ddd; }
        .form-control:focus { border-color: var(--footer-gold); box-shadow: 0 0 0 0.25rem rgba(238, 198, 67, 0.25); }
        .btn-gold { background-color: var(--footer-gold); color: #2c2c2c; font-weight: 600; padding: 12px; border-radius: 8px; border: none; transition: all 0.3s; }
        .btn-gold:hover { background-color: #d4af37; color: #000; transform: translateY(-2px); }
        .link-text { color: var(--footer-bg); text-decoration: none; font-size: 0.9rem; }
        .link-text:hover { color: var(--footer-gold); }
        .custom-footer { background-color: var(--footer-bg); color: var(--footer-text); font-family: 'Prompt', sans-serif; padding-top: 60px; padding-bottom: 20px; }
        .footer-brand { font-family: 'Abril Fatface', cursive; color: var(--footer-gold); font-size: 3rem; letter-spacing: 2px; }
        .footer-heading { color: var(--footer-gold); font-size: 1.8rem; font-weight: 600; }
        .footer-divider { border-top: 3px solid white; margin: 40px 0; }
        .footer-link { color: var(--footer-text); text-decoration: none; }
        .footer-link:hover { color: var(--footer-gold); }
    </style>
</head>
<body>
    <nav class="navbar" style="background-color: #d3d0d0ff; padding: 10px;">
        <form class="container-fluid d-flex align-items-center">
            <a href="index.php" style="text-decoration: none;">
                <span class="me-3 text-dark fw-bold" style="font-family: 'Abril Fatface'; font-size: 1.2rem;">CATVENGERS</span>
            </a>
            <a href="index.php" class="btn btn-outline-dark me-2 border-0">Home</a>
            <span class="text-dark ms-auto" style="font-size: 0.9rem;">Guest Mode</span>
        </form>
    </nav>
    <section class="login-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5 col-xl-4">
                    <div class="card card-login">
                        <div class="login-header">
                            <h2 class="brand-title">Login</h2>
                            <p class="mb-0" style="font-size: 0.9rem; opacity: 0.9;">ยินดีต้อนรับสู่ฐานทัพลับ</p>
                        </div>
                        <div class="login-body">
                            <?php if (!empty($error_message)): ?>
                                <div class="alert alert-danger text-center" role="alert">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> 
                                    <?php echo $error_message; ?>
                                </div>
                            <?php endif; ?>
                            <form action="" method="POST">
                                <div class="mb-3">
                                    <label for="username" class="form-label text-muted small">ชื่อผู้ใช้งาน / อีเมล</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                                        <input type="text" name="username" class="form-control border-start-0 ps-0" id="username" placeholder="CatHero01" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="form-label text-muted small">รหัสผ่าน</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-key"></i></span>
                                        <input type="password" name="password" class="form-control border-start-0 ps-0" id="password" placeholder="********" required>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="rememberMe">
                                        <label class="form-check-label small text-muted" for="rememberMe">จดจำฉันไว้</label>
                                    </div>
                                    <a href="#" class="link-text small">ลืมรหัสผ่าน?</a>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-gold">
                                        เข้าสู่ระบบ <i class="bi bi-box-arrow-in-right ms-1"></i>
                                    </button>
                                </div>
                                <div class="text-center mt-4">
                                    <p class="small text-muted mb-0">ยังไม่มีบัญชีใช่ไหม?</p>
                                    <a href="register.html" class="link-text fw-bold">สมัครสมาชิกฮีโร่ใหม่</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
                        <li class="mb-2"><a href="mailto:support@catvengers.com" class="footer-link">support@catvengers.com</a></li>
                        <li class="mb-2">+66 12 345 6789</li>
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