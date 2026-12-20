<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Basic Mathematics",
      "description" => "Algebra, geometry and problem solving, with worked examples after every lesson.",
      "image" => "math.jpg",
      "alt" => "Mathematics equations on a chalkboard",
      "lessons" => 12,
      "featured" => true,
      "category" => ["Subject" => "Mathematics", "Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title" => "Science",
      "description" => "Physics, chemistry and biology.",
      "image" => "science.jpg",
      "alt" => "Science laboratory flasks on a bench",
      "lessons" => 10,
      "category" => ["Subject" => "Science", "Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
      "title" => "Intro to Coding",
      "description" => "Learn HTML, CSS and your first program.",
      "image" => "code.jpg",
      "alt" => "Laptop screen showing computer code",
      "lessons" => 8,
      "category" => ["Subject" => "Computing", "Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title" => "English Writing",
      "description" => "Grammar, essays and clear communication.",
      "image" => "eng.jpg",
      "alt" => "Open books and a notebook for English writing",
      "lessons" => 9,
      "category" => ["Subject" => "English", "Level" => "Intermediate", "Length" => "5 weeks"]
    ],
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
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
      <!-- FIX 1: span opened and closed correctly -->
      <a href="#" class="logo">STUDY<span>NEST</span></a>

      <ul class="nav-links">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <div class="content">

      <section class="hero">
        <img src="https://picsum.photos/seed/studynest-hero/600/400" alt="Students studying together at a library table">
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

        <div class="gallery">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card<?= !empty($course["featured"]) ? " feature" : "" ?>">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>">
              <div class="card-body">
                <p class="card-meta"><span><?= (int) $course["lessons"] ?> lessons</span><?= htmlspecialchars($course["category"]["Level"]) ?></p>
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <a href="#materials" class="card-link">View lessons</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div><!-- FIX 2: closes .gallery -->
      </section><!-- FIX 2: closes .gallery-section -->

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

      <!-- FIX 3: prints the three calculated variables -->
      <section class="glance-section">
        <h2>Courses at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $line): ?>
            <li><?= htmlspecialchars($line) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-study">
          Beginner courses: <?= count($beginnerCourses) ?> of <?= count($featuredCourses) ?><br>
          Total study time: <?= $totalWeeks ?> weeks
        </p>
      </section>

    </div>

    <aside id="about">
      <h2>About</h2>

      <figure>
        <img src="name.jpg" alt="Campus building with students walking outside">
        <figcaption>StudyNest community, Kathmandu.</figcaption>
      </figure>

      <p>StudyNest is a free platform that helps students find good
         learning resources quickly.</p>

      <h3>Announcements</h3>
      <ul class="notice-list">
        <li>New coding course starts Monday.</li>
        <li>Mid-term revision week: 10 to 14 Dec.</li>
        <li>Library hours extended.</li>
      </ul>

      <h3>Term info</h3>
      <dl class="meta-list">
        <dt>Duration</dt>
        <dd>Twelve weeks</dd>
        <dt>Format</dt>
        <dd>Video, audio and notes</dd>
        <dt>Cost</dt>
        <dd>Free</dd>
      </dl>

      <h3>Quick links</h3>
      <ul class="notice-list">
        <li><a href="https://www.codingktm.org" target="_blank" rel="noopener">Coding Kathmandu</a></li>
        <li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a></li>
      </ul>
    </aside>
  </main>

  <footer id="contact">
    <p>StudyNest, Kathmandu</p>
    <p class="footer-mail"><a href="mailto:hello@studynest.example">hello@studynest.example</a></p>
    <small>&copy; 2026 StudyNest. All rights reserved.</small>
  </footer>
</body>
</html>