<?php
require 'config.php';

session_start();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username   = trim($_POST['username'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $password2  = $_POST['password_confirm'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $password2 === '') {
        $errors[] = 'Vui lòng nhập đầy đủ thông tin.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    } elseif ($password !== $password2) {
        $errors[] = 'Mật khẩu nhập lại không khớp.';
    } else {
        // check username trùng
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);
        if ($stmt->fetch()) {
            $errors[] = 'Username đã tồn tại.';
        }

        // check email trùng
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :e");
        $stmt->execute([':e' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email đã được sử dụng.';
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, email, password) 
                 VALUES (:u, :e, :p)"
            );
            $stmt->execute([
                ':u' => $username,
                ':e' => $email,
                ':p' => $hash
            ]);

            $_SESSION['user_id']  = $pdo->lastInsertId();
            $_SESSION['username'] = $username;

            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle = 'Đăng ký';
require 'partials/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="app-card">
            <div class="mb-3 text-center">
                <h1 class="h4 mb-1">Tạo tài khoản</h1>
                <p class="text-muted mb-0">Lưu trữ mọi việc cần làm của m.</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $err): ?>
                            <li><?= htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    >
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control"
                        >
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nhập lại mật khẩu</label>
                        <input
                            type="password"
                            name="password_confirm"
                            class="form-control"
                        >
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-2">
                    Đăng ký
                </button>

                <div class="text-center small text-muted">
                    Đã có tài khoản?
                    <a href="login.php">Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'partials/footer.php'; ?>
