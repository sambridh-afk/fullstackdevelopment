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

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Description, ImagePath, ImageAlt, DurationWeeks, Lessons, SubjectID, LevelID
     FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$subjects     = getSubjects($pdo);
$levels       = getLevels($pdo);
$currentImage = $record['ImagePath'];

$errors = [];
$data = [
    'title'       => $record['Title'],
    'description' => $record['Description'],
    'alt'         => $record['ImageAlt'],
    'weeks'       => $record['DurationWeeks'],
    'lessons'     => $record['Lessons'],
    'subject'     => $record['SubjectID'],
    'level'       => $record['LevelID'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$data, $errors] = validateCourse($pdo, $_POST);
    [$imageFile, $imagePath] = handleImageUpload($_FILES['file'] ?? null, $errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET Title = :title, Description = :description,
                     ImagePath = COALESCE(:image, ImagePath),
                     ImageAlt = :alt, DurationWeeks = :weeks, Lessons = :lessons,
                     SubjectID = :subject, LevelID = :level
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'title'       => $data['title'],
                'description' => $data['description'],
                'image'       => $imageFile, // NULL keeps the current image
                'alt'         => $data['alt'],
                'weeks'       => (int) $data['weeks'],
                'lessons'     => (int) $data['lessons'],
                'subject'     => (int) $data['subject'],
                'level'       => (int) $data['level'],
                'id'          => $id,
            ]);

            // Remove the old uploaded file after a new one is saved
            if ($imageFile !== null && !empty($record['ImagePath'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['ImagePath']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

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

$pageTitle  = 'Edit course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
?>

  <main class="main-single">
    <div class="content">
      <h2>Edit course</h2>
      <?php require __DIR__ . '/course-form.php'; ?>
    </div>
  </main>

<?php require __DIR__ . '/footer.php'; ?>