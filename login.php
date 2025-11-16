<?php
require 'config.php';


if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Vui lòng nhập đầy đủ username và mật khẩu.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
        $stmt->execute([':u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Sai username hoặc mật khẩu.';
        }
    }
}

$pageTitle = 'Đăng nhập';
require 'partials/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="app-card">
            <div class="mb-3 text-center">
                <h1 class="h4 mb-1">Đăng nhập</h1>
                <p class="text-muted mb-0">Quản lý công việc cá nhân</p>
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
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-2">
                    Đăng nhập
                </button>

                <div class="text-center small text-muted">
                    Chưa có tài khoản?
                    <a href="register.php">Đăng ký ngay</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'partials/footer.php'; ?>
