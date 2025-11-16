<?php
require 'auth_check.php';
require 'config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id AND user_id = :uid");
$stmt->execute([
    ':id'  => $id,
    ':uid' => $_SESSION['user_id']
]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $due_date    = $_POST['due_date'] ?? null;
    $status      = $_POST['status'] ?? 'open';

    if ($title === '') {
        $errors[] = 'Tiêu đề không được để trống.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE tasks
             SET title = :t, description = :d, due_date = :due, status = :st
             WHERE id = :id AND user_id = :uid"
        );
        $stmt->execute([
            ':t'   => $title,
            ':d'   => $description ?: null,
            ':due' => $due_date ?: null,
            ':st'  => $status,
            ':id'  => $id,
            ':uid' => $_SESSION['user_id']
        ]);

        header('Location: index.php');
        exit;
    }
}

$pageTitle = 'Sửa công việc';
require 'partials/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="app-card">
            <div class="mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h4 mb-1">Sửa công việc</h1>
                    <p class="text-muted mb-0 small">
                        Chỉnh lại thông tin, deadline và trạng thái.
                    </p>
                </div>
                <a href="index.php" class="btn btn-sm btn-outline-secondary">
                    &larr; Quay lại danh sách
                </a>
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
                    <label class="form-label">Tiêu đề</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST['title'] ?? $task['title']) ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                    ><?= htmlspecialchars($_POST['description'] ?? ($task['description'] ?? '')) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hạn chót</label>
                        <?php
                        $dueValue = '';
                        if (!empty($task['due_date'])) {
                            $dueValue = date('Y-m-d\TH:i', strtotime($task['due_date']));
                        }
                        if (!empty($_POST['due_date'])) {
                            $dueValue = $_POST['due_date'];
                        }
                        ?>
                        <input
                            type="datetime-local"
                            name="due_date"
                            class="form-control"
                            value="<?= htmlspecialchars($dueValue) ?>"
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <?php
                        $currStatus = $_POST['status'] ?? $task['status'] ?? 'open';
                        ?>
                        <select name="status" class="form-select">
                            <option value="open"  <?= $currStatus === 'open'  ? 'selected' : '' ?>>Chưa làm</option>
                            <option value="doing" <?= $currStatus === 'doing' ? 'selected' : '' ?>>Đang làm</option>
                            <option value="done"  <?= $currStatus === 'done'  ? 'selected' : '' ?>>Hoàn thành</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-outline-secondary">
                        Hủy
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'partials/footer.php'; ?>
