<?php
require_once 'auth_check.php';
require __DIR__ . '/connect.php';
require_once 'session_config.php';
require __DIR__ . '/connect.php';
require_once 'functions.php';

$subjects = getSubjects($pdo);
$levels   = getLevels($pdo);

$errors = [];
$data = ['title' => '', 'description' => '', 'alt' => '',
         'weeks' => '', 'lessons' => '', 'subject' => '', 'level' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validateCourse($pdo, $_POST);
    [$imageFile, $imagePath] = handleImageUpload($_FILES['file'] ?? null, $errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Course (Title, Description, ImagePath, ImageAlt, DurationWeeks, Lessons, SubjectID, LevelID)
                 VALUES (:title, :description, :image, :alt, :weeks, :lessons, :subject, :level)'
            );
            $stmt->execute([
                'title'       => $data['title'],
                'description' => $data['description'],
                'image'       => $imageFile, // NULL when no file was chosen
                'alt'         => $data['alt'],
                'weeks'       => (int) $data['weeks'],
                'lessons'     => (int) $data['lessons'],
                'subject'     => (int) $data['subject'],
                'level'       => (int) $data['level'],
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle  = 'Add course';
$buttonText = 'Add';
require __DIR__ . '/header.php';
?>

  <main class="main-single">
    <div class="content">
      <h2>Add course</h2>
      <?php require __DIR__ . '/course-form.php'; ?>
    </div>
  </main>

<?php require __DIR__ . '/footer.php'; ?>