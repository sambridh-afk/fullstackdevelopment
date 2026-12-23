<?php

function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}

function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
    $courses
  );
}

function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}

// Escapes any value for safe printing
function h($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Works out the src for a stored image: uploads/ first, then the main folder
function imageSrc($file) {
  if (empty($file)) {
    return '';
  }
  $name = basename($file);
  if (is_file(__DIR__ . '/uploads/' . $name)) {
    return 'uploads/' . rawurlencode($name);
  }
  return rawurlencode($name);
}

function getSubjects(PDO $pdo) {
  return $pdo->query('SELECT SubjectID, SubjectName FROM Subject ORDER BY SubjectName')->fetchAll();
}

function getLevels(PDO $pdo) {
  return $pdo->query('SELECT LevelID, LevelName FROM Level ORDER BY LevelID')->fetchAll();
}

// Validates the text fields. Returns [cleanData, errors]
function validateCourse(PDO $pdo, array $input) {
  $errors = [];
  $data = [
    'title'       => trim($input['title'] ?? ''),
    'description' => trim($input['description'] ?? ''),
    'alt'         => trim($input['alt'] ?? ''),
    'weeks'       => trim($input['weeks'] ?? ''),
    'lessons'     => trim($input['lessons'] ?? ''),
    'subject'     => trim($input['subject'] ?? ''),
    'level'       => trim($input['level'] ?? ''),
  ];

  if ($data['title'] === '' || mb_strlen($data['title']) > 100) {
    $errors[] = 'Title is required and must be 100 characters or fewer.';
  }
  if ($data['description'] === '' || mb_strlen($data['description']) > 255) {
    $errors[] = 'Description is required and must be 255 characters or fewer.';
  }
  if (mb_strlen($data['alt']) > 150) {
    $errors[] = 'Image description must be 150 characters or fewer.';
  }
  if (filter_var($data['weeks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
    $errors[] = 'Duration must be a whole number from 1 to 52.';
  }
  if (filter_var($data['lessons'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 200]]) === false) {
    $errors[] = 'Lessons must be a whole number from 1 to 200.';
  }

  $check = $pdo->prepare('SELECT 1 FROM Subject WHERE SubjectID = :id');
  $check->execute(['id' => (int) $data['subject']]);
  if (!$check->fetch()) {
    $errors[] = 'Please choose a valid subject.';
  }

  $check = $pdo->prepare('SELECT 1 FROM Level WHERE LevelID = :id');
  $check->execute(['id' => (int) $data['level']]);
  if (!$check->fetch()) {
    $errors[] = 'Please choose a valid level.';
  }

  return [$data, $errors];
}

// Secure upload: checks size and real file type, then moves the file.
// Returns [fileName, fullPath]; both are null when no file was chosen.
function handleImageUpload($file, array &$errors) {
  $maxSize = 2 * 1024 * 1024; // 2 MB
  $allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
  ];

  $imageFile = null;
  $imagePath = null;
  $mime = null;

  if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxSize) {
      $errors[] = 'File is too large (maximum 2 MB).';
    } else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);
      if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        $mime = null;
      }
    }
  }

  if (!$errors && $mime !== null) {
    $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $imagePath = __DIR__ . '/uploads/' . $imageFile;
    if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
      $errors[] = 'The image could not be saved.';
      $imageFile = null;
      $imagePath = null;
    }
  }

  return [$imageFile, $imagePath];
}