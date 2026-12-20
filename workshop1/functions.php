<?php
function getCoursesByLevel(array $courses, string $level): array {
  return array_values(array_filter(
    $courses,
    fn($c) => $c["category"]["Level"] === $level
  ));
}

function getCourseSummaries(array $courses): array {
  return array_map(
    fn($c) => $c["title"] . " (" . $c["lessons"] . " lessons, " . $c["category"]["Level"] . ")",
    $courses
  );
}

function getTotalWeeks(array $courses): int {
  $total = 0;
  foreach ($courses as $c) {
    $total += (int) $c["category"]["Length"]; // "6 weeks" becomes 6
  }
  return $total;
}