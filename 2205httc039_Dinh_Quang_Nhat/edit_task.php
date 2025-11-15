<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$task = $stmt->fetch();

if (!$task) die("Không tìm thấy công việc!");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE tasks SET title=?, description=?, due_date=?, status=? WHERE id=? AND user_id=?");
    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_POST['due_date'],
        $_POST['status'],
        $id,
        $_SESSION['user_id']
    ]);

    header("Location: dashboard.php");
}
?>

<form method="POST">
    <h2>Sửa công việc</h2>
    Tiêu đề: <input name="title" value="<?= $task['title'] ?>"><br>
    Mô tả: <textarea name="description"><?= $task['description'] ?></textarea><br>
    Hạn: <input type="date" name="due_date" value="<?= $task['due_date'] ?>"><br>

    Trạng thái:
    <select name="status">
        <option value="pending">Pending</option>
        <option value="in_progress">In Progress</option>
        <option value="completed">Completed</option>
    </select><br>

    <button>Lưu</button>
</form>
