<?php
require_once 'auth_check.php';
require __DIR__ . '/connect.php';
require_once 'session_config.php';
require __DIR__ . '/connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT CourseID, Title, ImagePath FROM Course WHERE CourseID = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);

        // Remove the uploaded image file, if there is one
        if (!empty($record['ImagePath'])) {
            $path = __DIR__ . '/uploads/' . basename($record['ImagePath']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete course';
require __DIR__ . '/header.php';
?>

  <main class="main-single">
    <div class="content">
      <h2>Delete course</h2>

      <?php if ($error): ?>
        <p class="error"><?= h($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete <strong><?= h($record['Title']) ?></strong>?</p>

      <form method="post" class="actions">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </div>
  </main>

<?php require __DIR__ . '/footer.php'; ?>