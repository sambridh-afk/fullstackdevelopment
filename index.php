<?php
  require_once 'session_config.php';
  require __DIR__ . '/connect.php';
  require_once 'functions.php';

  $search  = trim($_GET['q'] ?? '');
  $filter  = filter_var($_GET['filter'] ?? '', FILTER_VALIDATE_INT) ?: '';
  $page    = max(1, (int) ($_GET['page'] ?? 1));
  $perPage = 3;

  $where  = [];
  $params = [];
  if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
  }
  if ($filter !== '') {
    $where[] = 'c.LevelID = :filter';
    $params['filter'] = $filter;
  }
  $whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
  $fromSql  = ' FROM Course c
                INNER JOIN Subject s ON c.SubjectID = s.SubjectID
                INNER JOIN Level   l ON c.LevelID   = l.LevelID';

  $count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
  $count->execute($params);
  $totalRecords = (int) $count->fetchColumn();
  $totalPages   = max(1, (int) ceil($totalRecords / $perPage));
  $page         = min($page, $totalPages);
  $offset       = ($page - 1) * $perPage;

  $sql = 'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
                 c.DurationWeeks, c.Lessons, s.SubjectName, l.LevelName'
       . $fromSql . $whereSql
       . ' ORDER BY c.CourseID ASC LIMIT :limit OFFSET :offset';

  $stmt = $pdo->prepare($sql);
  foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
  }
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $rows = $stmt->fetchAll();

  $levels = getLevels($pdo);

  // All courses (not just this page) for the "at a glance" totals
  $allRows = $pdo->query(
    'SELECT c.Title, c.DurationWeeks, l.LevelName
     FROM Course c INNER JOIN Level l ON c.LevelID = l.LevelID
     ORDER BY c.CourseID'
  )->fetchAll();
  $allCourses = array_map(fn($r) => [
    "title"    => $r["Title"],
    "category" => [
      "Level"  => $r["LevelName"],
      "Length" => formatDuration((int) $r["DurationWeeks"]),
    ],
  ], $allRows);

  $beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
  $courseSummaries = getCourseSummaries($allCourses);
  $totalWeeks      = getTotalWeeks($allCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Learning platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav>
      <a href="index.php" class="logo">STUDY<span>NEST</span></a>

      <ul class="nav-links">
        <li><a href="#courses">Courses</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li><a href="add.php">Add course</a></li>
          <li><a href="logout.php">Logout (<?= h($_SESSION['username']) ?>)</a></li>
        <?php else: ?>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section class="hero">
        <img src="pic.png" alt="Students studying together at a library table">
        <div class="hero-text">
          <p class="eyebrow">Free learning for every student</p>
          <h1>Learn at your own pace</h1>
          <p>Courses, notes, videos and podcasts in one place. Pick a
             subject, follow the lessons and revise whenever you like.</p>
          <a href="#courses" class="button">Browse courses</a>
        </div>
      </section>

      <section class="gallery-section" id="courses">
        <h2>Popular courses</h2>

        <form method="get" action="index.php#courses" class="search-form">
          <input type="search" name="q" placeholder="Search by title"
                 value="<?= h($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $l): ?>
              <option value="<?= (int) $l['LevelID'] ?>"
                <?= (string) $l['LevelID'] === (string) $filter ? 'selected' : '' ?>>
                <?= h($l['LevelName']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="gallery">
          <?php foreach ($rows as $i => $row): ?>
            <article class="card<?= $i === 0 ? ' feature' : '' ?>">
              <?php if (!empty($row['ImagePath'])): ?>
                <img src="<?= h(imageSrc($row['ImagePath'])) ?>" alt="<?= h($row['ImageAlt']) ?>">
              <?php endif; ?>
              <div class="card-body">
                <p class="card-meta">
                  <span><?= h($row['Lessons']) ?> lessons</span><?= h($row['LevelName']) ?>
                </p>
                <h3><?= h($row['Title']) ?></h3>
                <p><?= h($row['Description']) ?></p>
                <a href="#materials" class="card-link">View lessons</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                  <p class="card-actions">
                    <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
                    <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
                  </p>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <nav class="pagination" aria-label="Pages">
            <?php for ($p = 1; $p <= $totalPages; $p++):
              $linkParams = ['page' => $p];
              if ($search !== '') { $linkParams['q'] = $search; }
              if ($filter !== '') { $linkParams['filter'] = $filter; }
              $url = 'index.php?' . http_build_query($linkParams) . '#courses';
            ?>
              <a href="<?= h($url) ?>"<?= $p === $page ? ' class="current"' : '' ?>><?= $p ?></a>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
      </section>

      <section class="media-section" id="media">
        <h2>Video &amp; audio lessons</h2>
        <figure>
          <video controls poster="pic.png">
            <source src="vid.mp4" type="video/mp4">
          </video>
          <figcaption>Sample video lesson: pause and play.</figcaption>
        </figure>

        <h3>Study podcast</h3>
        <audio controls>
          <source src="sound.mp3" type="audio/mpeg">
        </audio>
      </section>

      <section class="materials-section" id="materials">
        <h2>Study materials</h2>
        <ul class="materials">
          <li><h3>Notes</h3><p>Short summaries for every chapter.</p></li>
          <li><h3>Worksheets</h3><p>Practice questions with answers.</p></li>
          <li><h3>Past papers</h3><p>Prepare with real exam examples.</p></li>
          <li><h3>Cheat sheets</h3><p>One-page formula and rule guides.</p></li>
        </ul>
      </section>