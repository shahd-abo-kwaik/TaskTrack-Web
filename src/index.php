<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

session_start();

$pdo = \TaskTrack\Database::connection();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid request token.');
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'add') {

        $title = trim((string) ($_POST['title'] ?? ''));

        if ($title === '' || strlen($title) > 120) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Please enter a task title (maximum 120 characters).'
            ];
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO tasks (title) VALUES (:title)'
            );

            $stmt->execute(['title' => $title]);

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Task added successfully!'
            ];
        }

    } elseif ($action === 'toggle') {

        $id = filter_var($_POST['task_id'] ?? null, FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            $stmt = $pdo->prepare(
                'UPDATE tasks
                 SET is_completed = CASE
                     WHEN is_completed = 0 THEN 1 ELSE 0
                 END
                 WHERE id = :id'
            );

            $stmt->execute(['id' => $id]);
        }

    } elseif ($action === 'delete') {

        $id = filter_var($_POST['task_id'] ?? null, FILTER_VALIDATE_INT);

        if ($id && $id > 0) {
            $stmt = $pdo->prepare(
                'DELETE FROM tasks WHERE id = :id'
            );

            $stmt->execute(['id' => $id]);

            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Task deleted successfully!'
            ];
        }
    }

    header('Location: /');
    exit;
}

$tasks = $pdo->query(
    'SELECT * FROM tasks
     ORDER BY is_completed ASC, id DESC'
)->fetchAll();

$total = (int) $pdo->query(
    'SELECT COUNT(*) FROM tasks'
)->fetchColumn();

$completed = (int) $pdo->query(
    'SELECT COUNT(*) FROM tasks WHERE is_completed = 1'
)->fetchColumn();

$active = $total - $completed;

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskTrack | Manage Your Tasks</title>
    <link rel="stylesheet" href="/style.css">
    <script defer src="/app.js"></script>
</head>

<body>

<div class="container">

    <header class="header">
        <a href="/" class="logo">TaskTrack<span>.</span></a>
        <span class="header-label">TASK MANAGEMENT</span>
    </header>

    <main>

        <section class="hero">
            <p class="eyebrow">YOUR PERSONAL WORKSPACE</p>
            <h1>Get things done.</h1>
            <p class="subtitle">
                Organize your day, track your progress,
                and focus on what matters.
            </p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <span>Total Tasks</span>
                <strong><?= $total ?></strong>
            </div>

            <div class="stat-card">
                <span>Active</span>
                <strong><?= $active ?></strong>
            </div>

            <div class="stat-card">
                <span>Completed</span>
                <strong><?= $completed ?></strong>
            </div>

        </section>

        <?php if ($flash): ?>
            <div class="alert <?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>

        <section class="task-section">

            <div class="section-heading">
                <div>
                    <p class="eyebrow">STAY ORGANIZED</p>
                    <h2>My Tasks</h2>
                </div>

                <span class="task-count">
                    <?= $total ?> tasks
                </span>
            </div>

            <form method="POST" class="add-form">

                <input type="hidden" name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>">

                <input type="hidden" name="action" value="add">

                <input
                    type="text"
                    name="title"
                    placeholder="What needs to be done?"
                    maxlength="120"
                    required
                >

                <button type="submit" class="add-button">
                    + Add Task
                </button>

            </form>

            <div class="task-list">

                <?php if (empty($tasks)): ?>

                    <div class="empty-state">
                        <h3>No tasks yet!</h3>
                        <p>Add your first task and start being productive.</p>
                    </div>

                <?php else: ?>

                    <?php foreach ($tasks as $task): ?>

                        <div class="task-item <?= $task['is_completed'] ? 'completed' : '' ?>">

                            <div class="task-info">
                                <span class="task-title">
                                    <?= e($task['title']) ?>
                                </span>

                                <small>
                                    <?= e($task['created_at']) ?>
                                </small>
                            </div>

                            <div class="task-actions">

                                <form method="POST">
                                    <input type="hidden" name="csrf_token"
                                        value="<?= e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="task_id"
                                        value="<?= (int) $task['id'] ?>">

                                    <button type="submit" class="complete-button">
                                        <?= $task['is_completed'] ? 'Reopen' : 'Complete' ?>
                                    </button>
                                </form>


                                <form method="POST">
                                    <input type="hidden" name="csrf_token"
                                        value="<?= e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="task_id"
                                        value="<?= (int) $task['id'] ?>">

                                    <button
                                        type="submit"
                                        class="delete-button"
                                        data-confirm="Delete this task?"
                                    >
                                        Delete
                                    </button>
                                </form>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

    </main>

    <footer>
        TaskTrack &copy; <?= date('Y') ?> — Stay focused. Stay productive.
    </footer>

</div>

</body>
</html>
